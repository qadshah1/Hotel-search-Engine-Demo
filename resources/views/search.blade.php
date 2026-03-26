@extends('layouts.app')

@section('content')




<div class="container my-4 d-flex justify-content-center">
    <div class="w-100" style="max-width: 900px;">

        <h1 class="mb-4 text-center">Select Your Stay</h1>

        <!-- Search Form -->
        <form id="searchForm" class="bg-white p-4 rounded-4 shadow-sm d-flex gap-3 align-items-end mb-4 flex-wrap justify-content-center">

            <div class="flex-fill" style="min-width: 150px;">
                <label class="form-label small text-muted">CHECK-IN</label>
                <input type="text" id="check_in" name="check_in" class="form-control" autocomplete="off">
            </div>

            <div class="flex-fill" style="min-width: 150px;">
                <label class="form-label small text-muted">CHECK-OUT</label>
                <input type="text" id="check_out" name="check_out" class="form-control" autocomplete="off">
            </div>

            <div style="min-width: 100px;">
                <label class="form-label small text-muted">ADULTS</label>
                <input type="number" name="adults" class="form-control" value="1" min="1" max="3">
            </div>

            <div>
                <button type="submit" class="btn btn-dark px-4">
                    🔍 Search
                </button>
            </div>

        </form>

        <!-- Loader -->
        <div id="loader" class="text-center my-4" style="display:none;">
            <div class="spinner-border text-dark" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-2">Searching for available rooms...</p>
        </div>

        <!-- Search Results -->
        <div id="searchResults" class="list-group">
            <!-- Rooms will be rendered here -->
        </div>
    </div>
</div>
@endsection


@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<script>

$(function() {
    // Initialize datepickers
    var today = new Date();
    $("#check_in").datepicker({
        dateFormat: 'yy-mm-dd',
        minDate: today,
        onSelect: function(selectedDate) {
            var minCheckout = new Date(selectedDate);
            minCheckout.setDate(minCheckout.getDate() + 1);
            $("#check_out").datepicker("option", "minDate", minCheckout);
        }
    });
    $("#check_out").datepicker({ dateFormat: 'yy-mm-dd', minDate: today });

    // Limit adults input to max 3
    $("input[name='adults']").on('input', function() {
        let val = parseInt($(this).val());
        if (val > 3) $(this).val(3);
        if (val < 1) $(this).val(1);
    });

    // AJAX Search
    $('#searchForm').on('submit', function(e){
        e.preventDefault();

        let data = {};
        new FormData(this).forEach((v,k)=>data[k]=v);

        // Show loader
        $('#loader').show();
        $('#searchResults').hide();

        fetch("{{ route('api.search') }}", {
            method: "POST",
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(results => {
            $('#loader').hide();
            $('#searchResults').show().html('');

            let container = $('#searchResults');
            if(results.length === 0){
                container.html('<p class="text-muted text-center">No rooms available for selected dates.</p>');
                return;
            }

            results.forEach(room => {
                container.append(`
<div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="row g-0">

        <!-- Image -->
        <div class="col-md-5">
            <img src="${room.image_url}" 
                 class="img-fluid h-100 w-100 object-fit-cover" 
                 style="min-height:250px;" 
                 alt="${room.room_type}">
        </div>

        <!-- Content -->
        <div class="col-md-7 p-4 d-flex flex-column justify-content-between">

            <!-- Room Info -->
            <div class="text-center text-md-start">
                <h4 class="fw-bold mb-2">${room.room_type}</h4>
                <p class="text-muted mb-3">${room.description}</p>
            </div>

            <!-- Pricing -->
            <div>

                <!-- Room Only -->
                <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3 flex-wrap">
                    <div class="text-center text-md-start mb-2 mb-md-0">
                        <div class="fw-semibold">Room Only</div>
                        <small class="text-success me-2">${room.discount['long_stay'] ? '-' + room.discount['long_stay'] + '%' : ''}</small>
                        <small class="text-danger">${room.discount['last_minute'] ? '-' + room.discount['last_minute'] + '%' : ''}</small>
                        <div>
                            <span class="text-muted text-decoration-line-through me-2">
                                ₹${room.base_price}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex flex-column text-center text-md-end">
                            <span class="fw-bold fs-5">
                              ₹${room.price}
                            </span>
                            <small class="text-muted">
                              ${room.nights} nights
                            </small>
                        </div>

                        <button class="btn btn-dark rounded-pill px-4">
                        Select
                        </button>
                    </div>
                </div>

                <!-- With Breakfast -->
                <div class="d-flex justify-content-between align-items-center border-top pt-3 flex-wrap">
                    <div class="text-center text-md-start mb-2 mb-md-0">
                        <div class="fw-semibold">With Breakfast</div>
                        <small class="text-success me-2">${room.discount['long_stay'] ? '-' + room.discount['long_stay'] + '%' : ''}</small>
                        <small class="text-danger">${room.discount['last_minute'] ? '-' + room.discount['last_minute'] + '%' : ''}</small>
                        <div>
                            <span class="text-muted text-decoration-line-through me-2">
                                ₹${room.base_price + room.breakfast_price}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex flex-column text-center text-md-end">
                            <span class="fw-bold fs-5">
                              ₹${room.priceWithBreakfast}
                            </span>
                            <small class="text-muted">
                              ${room.nights} nights
                            </small>
                        </div>

                        <button class="btn btn-dark rounded-pill px-4">
                        Select
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
`);
            });
        })
        .catch(err => {
            console.error(err);
            $('#loader').hide();
            $('#searchResults').show().html('<p class="text-center text-danger">An error occurred while searching.</p>');
        });
    });
});
</script>
@endsection