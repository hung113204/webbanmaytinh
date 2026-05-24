<style>
    /* --- 1. CSS CHO POPUP SUCCESS (STYLE SHOPEE/LAZADA) --- */
    :root {
        --success-color: #4CAF50;
        --bg-overlay: rgba(0, 0, 0, 0.6);
    }

    /* Container chính */
    .success-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100vh;
        background: var(--bg-overlay);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s;
        z-index: 9999;
    }

    .success-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .success-box {
        background: white;
        padding: 30px 50px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        transform: scale(0.8);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .success-overlay.active .success-box {
        transform: scale(1);
    }

    /* Animation SVG */
    .checkmark-wrapper {
        width: 80px; 
        height: 80px; 
        margin: 0 auto 15px;
    }

    .checkmark {
        width: 80px; 
        height: 80px; 
        border-radius: 50%; 
        display: block;
        stroke-width: 3; 
        stroke: white; 
        stroke-miterlimit: 10;
        background: transparent;
        animation: change-bg 0.4s ease-in-out 0.4s forwards, bounce-svg 0.6s ease-in-out 0.6s both;
    }

    .checkmark__circle {
        stroke-dasharray: 166; 
        stroke-dashoffset: 166; 
        stroke-width: 3;
        stroke-miterlimit: 10; 
        stroke: var(--success-color); 
        fill: none;
    }

    .checkmark__check {
        transform-origin: 50% 50%; 
        stroke-dasharray: 48; 
        stroke-dashoffset: 48;
        stroke: var(--success-color);
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.4s forwards, 
                   scale 0.3s ease-in-out 0.7s both,
                   to-white 0.1s linear 0.6s forwards;
    }

    /* Keyframes kích hoạt khi có class .active */
    .success-overlay.active .checkmark__circle {
        animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }

    .success-overlay.active .checkmark__check {
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.4s forwards, 
                   scale 0.3s ease-in-out 0.7s both,
                   to-white 0.1s linear 0.6s forwards;
    }

    .success-overlay.active .checkmark {
        animation: change-bg 0.4s ease-in-out 0.4s forwards, 
                   bounce-svg 0.6s ease-in-out 0.6s both;
    }
    
    @keyframes stroke { 
        100% { stroke-dashoffset: 0; } 
    }
    
    @keyframes scale { 
        0%, 100% { transform: none; } 
        50% { transform: scale3d(1.2, 1.2, 1); } 
    }
    
    @keyframes change-bg {
        100% { background-color: var(--success-color); }
    }

    @keyframes to-white {
        100% { stroke: #ffffff; }
    }

    @keyframes bounce-svg { 
        0% { transform: scale(1); } 
        50% { transform: scale(1.1); } 
        100% { transform: scale(1); } 
    }

    .success-text {
        font-size: 18px; 
        color: #333; 
        font-weight: 600; 
        margin-top: 10px;
        opacity: 0; 
        transform: translateY(20px); 
        transition: all 0.4s ease 0.6s;
    }

    .success-overlay.active .success-text {
        opacity: 1; 
        transform: translateY(0);
    }

    /* --- 2. CSS CHO CÁC ALERT CŨ (ERROR/WARNING) --- */
    @keyframes slideDown { 
        from { transform: translateY(-20px); opacity: 0; } 
        to { transform: translateY(0); opacity: 1; } 
    }
    
    @keyframes scaleIn { 
        0% { transform: scale(0); } 
        50% { transform: scale(1.1); } 
        100% { transform: scale(1); } 
    }
    
    .alert-msg { 
        animation: slideDown 0.4s ease-out; 
    }
    
    .loading-spinner {
        width: 40px; 
        height: 40px; 
        border: 3px solid #e5e7eb;
        border-top-color: #3b82f6; 
        border-radius: 50%;
        animation: rotate 1s linear infinite;
    }
    
    @keyframes rotate { 
        from { transform: rotate(0deg); } 
        to { transform: rotate(360deg); } 
    }
</style>


{{-- ========================================== --}}
{{-- PHẦN HIỂN THỊ HTML --}}
{{-- ========================================== --}}

{{-- 1. SUCCESS ALERT (DẠNG POPUP MODAL) --}}
@if (Session::has('success'))
    <div class="success-overlay" id="laravelSuccessPopup">
        <div class="success-box">
            <div class="checkmark-wrapper">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>
            <p class="success-text">{{ Session::get('success') }}</p>
        </div>
    </div>
@endif


{{-- 2. ERROR ALERT (GIỮ NGUYÊN DẠNG BANNER) --}}
@if (Session::has('error'))
    <div class="alert-msg alert-error" style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f87171; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: #fecaca; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease-out;">
                <i class="fas fa-exclamation-circle" style="font-size: 28px; color: #dc2626;"></i>
            </div>
            <span style="font-weight: 500;">{{ Session::get('error') }}</span>
        </div>
        <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; cursor: pointer; color: inherit; font-size: 24px; padding: 0 5px;">&times;</button>
    </div>
@endif


{{-- 3. VALIDATION ERRORS (GIỮ NGUYÊN) --}}
@if ($errors->any())
    <div class="alert-msg alert-danger" style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f87171;">
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: #fecaca; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease-out;">
                <i class="fas fa-exclamation-triangle" style="font-size: 24px; color: #dc2626;"></i>
            </div>
            <strong>Vui lòng kiểm tra lại dữ liệu:</strong>
        </div>
        <ul style="margin-left: 80px; list-style-type: disc;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


{{-- 4. WARNING ALERT (GIỮ NGUYÊN) --}}
@if (Session::has('warning'))
    <div class="alert-msg alert-warning" style="background: #fef3c7; color: #92400e; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #fbbf24; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: #fde68a; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease-out;">
                <i class="fas fa-exclamation-triangle" style="font-size: 28px; color: #d97706;"></i>
            </div>
            <span style="font-weight: 500;">{{ Session::get('warning') }}</span>
        </div>
        <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; cursor: pointer; color: inherit; font-size: 24px; padding: 0 5px;">&times;</button>
    </div>
@endif


{{-- 5. INFO ALERT (GIỮ NGUYÊN) --}}
@if (Session::has('info'))
    <div class="alert-msg alert-info" style="background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #60a5fa; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: #bfdbfe; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease-out;">
                <i class="fas fa-info-circle" style="font-size: 28px; color: #2563eb;"></i>
            </div>
            <span style="font-weight: 500;">{{ Session::get('info') }}</span>
        </div>
        <button onclick="this.parentElement.style.display='none'" style="background: none; border: none; cursor: pointer; color: inherit; font-size: 24px; padding: 0 5px;">&times;</button>
    </div>
@endif


{{-- LOADING OVERLAY (DÙNG CHO SUBMIT FORM) --}}
<div id="loadingOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9998; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 12px; text-align: center;">
        <div class="loading-spinner" style="margin: 0 auto 15px;"></div>
        <p style="margin: 0; color: #374151; font-weight: 500;">Đang xử lý...</p>
    </div>
</div>


{{-- ========================================== --}}
{{-- SCRIPT XỬ LÝ JS --}}
{{-- ========================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. XỬ LÝ POPUP SUCCESS ---
    const successPopup = document.getElementById('laravelSuccessPopup');
    if (successPopup) {
        // Cuộn lên đầu trang trước khi hiển thị popup
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Cho delay nhỏ để animation chạy mượt
        setTimeout(() => {
            successPopup.classList.add('active');
        }, 100);

        // Tự động tắt sau 2.5 giây
        setTimeout(() => {
            successPopup.classList.remove('active');
            // Sau khi animation ẩn chạy xong thì ẩn hẳn div đi
            setTimeout(() => {
                successPopup.style.display = 'none';
            }, 300); 
        }, 2500);
    }

    // --- 2. XỬ LÝ CÁC ALERT CÒN LẠI (ERROR/INFO...) ---
    const alerts = document.querySelectorAll('.alert-msg');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'slideDown 0.4s ease-out reverse';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 400);
        }, 5000); // 5 giây tự ẩn
    });

    // --- 3. LOADING SPINNER KHI SUBMIT FORM ---
    const allForms = document.querySelectorAll('form:not(.delete-form):not(.no-loading)');
    const overlay = document.getElementById('loadingOverlay');
    
    allForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (e.defaultPrevented) {
                return; 
            }

            if (overlay) {
                overlay.style.display = 'flex';
            }
        });
    });
});
</script>
