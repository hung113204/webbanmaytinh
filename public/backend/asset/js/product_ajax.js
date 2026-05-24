var uploadedImages = [];
var uploadedFileNames = []; // Mảng này gây ra lỗi không chọn lại được ảnh cũ

$(document).ready(function () {
    // 1. XỬ LÝ ẢNH ĐẠI DIỆN (Thumbnail) - Giữ nguyên logic của bạn
    $("#file").on("change", function () {
        var file = this.files[0];
        if (!file) return;

        var formData = new FormData();
        formData.append("file", file);

        $("#thumbnailStatus").text("Đang upload...").css("color", "orange");

        $.ajax({
            url: "/upload", // Đảm bảo route này đúng
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (response.success) {
                    $("#thumbnailStatus")
                        .text("✓ Upload thành công")
                        .css("color", "green");
                    var img =
                        '<img src="' +
                        response.url +
                        '" style="max-width: 200px;">';
                    $("#thumbnailPreview").html(img).show();
                    $("#thumbnailPath").val(response.path);
                } else {
                    $("#thumbnailStatus")
                        .text("✗ Lỗi upload")
                        .css("color", "red");
                }
            },
            error: function () {
                $("#thumbnailStatus").text("✗ Lỗi server").css("color", "red");
            },
        });
    });

    $("#removeThumbnail").on("click", function () {
        $("#thumbnailPreview").hide().html("");
        $("#thumbnailPath").val("");
        $("#file").val("");
        $("#thumbnailStatus").text("Chưa chọn ảnh").css("color", "#666");
    });

    // 2. XỬ LÝ GALLERY ẢNH (Phần sửa lỗi)
    $("#uploadImages").on("change", function () {
        var files = this.files;
        if (files.length === 0) return;

        var formData = new FormData();
        var hasNewFile = false;
        var newFilesCount = 0;

        // Tạo mảng tạm để lưu tên file của đợt upload này
        // Mục đích: để gán vào nút xóa, giúp lúc xóa biết đường mà xóa tên khỏi danh sách chặn
        var currentBatchNames = [];

        for (var i = 0; i < files.length; i++) {
            var file = files[i];

            // Logic chặn trùng tên file
            if (uploadedFileNames.includes(file.name)) {
                console.log("Bỏ qua file trùng: " + file.name);
                continue;
            }

            formData.append("files[]", file);

            // Thêm vào danh sách đã upload
            uploadedFileNames.push(file.name);
            // Thêm vào danh sách tạm của đợt này
            currentBatchNames.push(file.name);

            hasNewFile = true;
            newFilesCount++;
        }

        if (!hasNewFile) {
            alert("Các ảnh bạn chọn đã tồn tại trong danh sách!");
            $(this).val("");
            return;
        }

        $("#fileCount")
            .text("Đang upload " + newFilesCount + " ảnh...")
            .css("color", "orange");

        $.ajax({
            url: "/upload-multiple", // Đảm bảo route này đúng
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (response.success && response.data) {
                    // response.data trả về mảng các đường dẫn ảnh từ server
                    response.data.forEach(function (imgData, index) {
                        uploadedImages.push(imgData.path);

                        // Lấy tên file gốc tương ứng theo thứ tự index
                        // Lưu ý: Cách này đúng nếu Server xử lý tuần tự và trả về đúng thứ tự gửi lên
                        var originalName = currentBatchNames[index] || "";

                        var imgHtml =
                            '<div class="img-preview-item" style="width: 100px; height: 100px; position: relative; border-radius: 5px; overflow: hidden; border: 1px solid #e5e7eb; float: left; margin-right: 10px; margin-bottom: 10px;">' +
                            '<img src="' +
                            imgData.url +
                            '" style="width: 100%; height: 100%; object-fit: cover;">' +
                            // SỬA QUAN TRỌNG: Thêm data-name chứa tên file gốc vào nút xóa
                            '<button type="button" class="remove-product-img" data-path="' +
                            imgData.path +
                            '" data-name="' +
                            originalName +
                            '" style="position: absolute; top: 2px; right: 2px; background: red; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px;">×</button>' +
                            "</div>";

                        $("#imagePreviewContainer").append(imgHtml);
                    });

                    $("#productImages").val(JSON.stringify(uploadedImages));

                    $("#fileCount")
                        .text("✓ Đã thêm " + newFilesCount + " ảnh mới")
                        .css("color", "green");
                } else {
                    $("#fileCount").text("✗ Có lỗi xảy ra").css("color", "red");
                }
                $("#uploadImages").val(""); // Reset input file để chọn lại được
            },
            error: function () {
                $("#fileCount")
                    .text("✗ Lỗi kết nối Server")
                    .css("color", "red");
            },
        });
    });

    // 3. XỬ LÝ XÓA ẢNH (Sửa lỗi không thêm lại được ảnh cũ)
    $(document).on("click", ".remove-product-img", function () {
        var path = $(this).data("path"); // Đường dẫn trên server
        var nameToRemove = $(this).data("name"); // Tên file gốc (VD: hinh1.jpg)

        // 1. Xóa khỏi mảng đường dẫn (để cập nhật DB)
        uploadedImages = uploadedImages.filter(function (item) {
            return item !== path;
        });

        // 2. SỬA QUAN TRỌNG: Xóa khỏi mảng tên file (để cho phép chọn lại)
        if (nameToRemove) {
            uploadedFileNames = uploadedFileNames.filter(function (name) {
                return name !== nameToRemove;
            });
        }

        // Cập nhật lại input hidden
        $("#productImages").val(JSON.stringify(uploadedImages));

        // Xóa giao diện
        $(this).closest(".img-preview-item").remove();

        // Cập nhật thông báo
        if (uploadedImages.length === 0) {
            $("#fileCount").text("Chưa chọn ảnh nào").css("color", "#666");
        } else {
            $("#fileCount")
                .text("Đang có " + uploadedImages.length + " ảnh")
                .css("color", "green");
        }
    });
});
