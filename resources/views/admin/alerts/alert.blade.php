@if ($message = Session::get('success'))
    <div class="alert alert-success alert-block mt-1">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <strong>{{ $message }}</strong>
    </div>
@endif