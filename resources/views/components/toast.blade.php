@if(session('success') || $errors->any())<div class="toast">{{ session('success') ?? $errors->first() }}</div>@endif
