<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- 1. Tên chương trình --}}
    <div class="input-group col-span-1 md:col-span-2">
        <label class="font-semibold block mb-1">
            Tên chương trình <span style="color: red;">*</span>
        </label>
        <input type="text" name="name" 
            value="{{ old('name', $campaign->name ?? '') }}"
            placeholder="VD: Sale 11/11, Xả kho cuối năm..."
            class="@error('name') border-red-500 @enderror form-control" />
        @error('name')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    @php
        // Đổi định dạng về chuẩn Y-m-d H:i để Javascript đọc được giá trị ban đầu
        $startTime = old('start_time', isset($campaign->start_time) ? date('Y-m-d H:i', strtotime($campaign->start_time)) : '');
        $endTime = old('end_time', isset($campaign->end_time) ? date('Y-m-d H:i', strtotime($campaign->end_time)) : '');
    @endphp

    {{-- 2. Thời gian bắt đầu --}}
    <div class="input-group">
        <label class="font-semibold block mb-1">
            Thời gian bắt đầu <span style="color: red;">*</span>
        </label>
        {{-- Đổi type="datetime-local" thành type="text" và thêm class flatpickr --}}
        <input type="text" name="start_time" 
            value="{{ $startTime }}"
            placeholder="Chọn ngày bắt đầu..."
            class="form-control flatpickr-input @error('start_time') border-red-500 @enderror" />
        @error('start_time')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- 3. Thời gian kết thúc --}}
    <div class="input-group">
        <label class="font-semibold block mb-1">
            Thời gian kết thúc <span style="color: red;">*</span>
        </label>
        <input type="text" name="end_time" 
            value="{{ $endTime }}"
            placeholder="Chọn ngày kết thúc..."
            class="form-control flatpickr-input @error('end_time') border-red-500 @enderror" />
        @error('end_time')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- 4. Trạng thái --}}
    <div class="input-group">
        <label class="font-semibold block mb-1">Trạng thái</label>
        <select name="status" class="form-control">
            @php
                $status = old('status', $campaign->status ?? 'draft');
            @endphp
            <option value="draft" {{ $status == 'draft' ? 'selected' : '' }}>Bản nháp (Chưa chạy)</option>
            <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Kích hoạt (Chạy ngay)</option>
            <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Tạm dừng</option>
            <option value="finished" {{ $status == 'finished' ? 'selected' : '' }}>Đã kết thúc</option>
        </select>
    </div>

</div>

{{-- SCRIPT CẤU HÌNH NGÀY THÁNG TIẾNG VIỆT --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        flatpickr(".flatpickr-input", {
            enableTime: true,             
            dateFormat: "Y-m-d H:i",     
            altInput: true,              
            altFormat: "d-m-Y H:i",       
            time_24hr: true,             
            locale: "vn",                
            allowInput: true              
        });
    });
</script>