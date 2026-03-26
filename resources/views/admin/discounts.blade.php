@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Discount Configuration</h2>

    <!-- Long Stay -->
    <div class="mb-5 p-4 border rounded">
        <h4>Long Stay Discounts</h4>
        <p>Applied when the stay meets minimum night thresholds.</p>
        <table class="table table-bordered" id="longStayTable">
            <thead>
                <tr>
                    <th>Min Nights</th>
                    <th>Discount %</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- Last Minute -->
    <div class="mb-5 p-4 border rounded">
        <h4>Last Minute Discounts</h4>
        <p>Applied when check-in is within a specified number of days from today.</p>
        <table class="table table-bordered" id="lastMinuteTable">
            <thead>
                <tr>
                    <th>Days Ahead</th>
                    <th>Discount %</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>


<!-- Toast -->
<div id="toast" style="position: fixed; bottom: 20px; right: 20px; display:none; background: #d4edda; color:#155724; padding: 10px 20px; border-radius: 5px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
    Saved!
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function renderTable(data, tableId, type) {
    let tbody = '';
    data.forEach(d => {
        if(type==='long_stay'){
            tbody += `<tr>
                <td><input type="number" class="form-control dis-input" data-id="${d.id}" data-field="min_nights" value="${d.min_nights}"></td>
                <td><input type="number" class="form-control dis-input" data-id="${d.id}" data-field="value" value="${d.value}"></td>
            </tr>`;
        } else {
            tbody += `<tr>
                <td><input type="number" class="form-control dis-input" data-id="${d.id}" data-field="valid_days_before_checkin" value="${d.valid_days_before_checkin}"></td>
                <td><input type="number" class="form-control dis-input" data-id="${d.id}" data-field="value" value="${d.value}"></td>
            </tr>`;
        }
    });
    $(tableId + ' tbody').html(tbody);
}

// Load Discounts
function loadDiscounts() {
    $.get('/api/discounts/long-stay', function(data){ renderTable(data,'#longStayTable','long_stay'); });
    $.get('/api/discounts/last-minute', function(data){ renderTable(data,'#lastMinuteTable','last_minute'); });
}

// Auto-save on input change
$(document).on('change','.dis-input', function(){
    let id = $(this).data('id');
    let field = $(this).data('field');
    let value = $(this).val();
    let type = $(this).closest('table').attr('id')==='longStayTable' ? 'long-stay' : 'last-minute';
    let url = type==='long-stay' ? '/api/discounts/long-stay/update' : '/api/discounts/last-minute/update';

    let payload = { id: id };
    payload[field] = value;
    payload._token = '{{ csrf_token() }}';

    $.post(url, payload, function(res){
        if(res.success){
			showToast();
            $(this).closest('tr').css('background','#d4edda');
            setTimeout(()=>$(this).closest('tr').css('background',''),800);
        }
    }.bind(this));
});


// Show toast
function showToast() {
    $('#toast').fadeIn(200).delay(800).fadeOut(400);
}

// Init
loadDiscounts();
</script>
@endsection