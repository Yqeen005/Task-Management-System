@if(session('success'))<div class="alert" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert error" role="alert">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert error" role="alert">يرجى مراجعة الحقول المدخلة.</div>@endif
