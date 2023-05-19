@if ($message = Session::get('success'))
    <div class="alert alert-success alert-block mt-1 p-3 rounded">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <strong>{{ $message }}</strong>
    </div>

@elseif ($message = Session::get('error'))
    <div class="alert alert-danger alert-block mt-1 p-3 rounded">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <strong>{{ $message }}</strong>
    </div>
@endif