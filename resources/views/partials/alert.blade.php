@if(\Session::has('success'))
    <div class="alert alert-success" id="Message">
        {{\Session::get('success')}}
    </div>

@elseif(\Session::has('error'))
    <div class="alert alert-danger" id="Message">
        {{\Session::get('error')}}
    </div>

@elseif(\Session::has('message'))
    <div class="alert alert-danger" id="Message">
        {{\Session::get('message')}}
    </div>
@endif

<script>

    setTimeout(function() {
        $('#Message').fadeOut('slow');
    }, 5000);

</script>

