@if(session('ok'))
    <div class="flash ok">{{ session('ok') }}</div>
@endif
@if(session('err'))
    <div class="flash err">{{ session('err') }}</div>
@endif
@if($errors->any())
    <div class="flash err">
        <ul class="err-list">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
