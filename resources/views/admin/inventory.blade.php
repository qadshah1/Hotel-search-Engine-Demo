@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Inventory & Pricing</h2>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#standard">Standard</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#deluxe">Deluxe</button>
        </li>
    </ul>
	
	<div id="successMsg" class="alert alert-success d-none"></div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="standard" >
            <table class="table table-bordered" id="standardTable"></table>
        </div>
        <div class="tab-pane fade" id="deluxe">
            <table class="table table-bordered" id="deluxeTable"></table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function renderTable(data, tableId, name){
    let html = `
        <thead>
            <tr>
                <th>Room Type</th>
				<th>Date</th>
                <th>Avail Rooms</th>
                <th>1P</th>
                <th>2P</th>
                <th>3P</th>
                <th>Breakfast</th>
            </tr>
        </thead><tbody>
    `;

    data.forEach(inv => {
        html += `
            <tr>
                <td>${name}</td>
				<td>${new Date(inv.date).toLocaleDateString('en-GB', {
					day: '2-digit',
					month: 'short',
					year: 'numeric'
				})}</td>
                ${inputCell(inv,'available_rooms')}
                ${inputCell(inv,'price')}
                ${inputCell(inv,'two_person_price')}
                ${inputCell(inv,'three_person_price')}
                ${inputCell(inv,'breakfast_price')}
            </tr>
        `;
    });

    html += `</tbody>`;
    $(tableId).html(html);
}

function inputCell(inv, field){
    return `<td>
        <input type="number"
            class="form-control inv-input"
            data-id="${inv.id}"
            data-field="${field}"
            value="${inv[field]}">
    </td>`;
}

// Load Data
function loadInventory(){
    fetch('/api/inventory')
    .then(res => res.json())
    .then(data => {
        renderTable(data.standard, '#standardTable', 'Standard Room ');
        renderTable(data.deluxe, '#deluxeTable', 'Deluxe Room');
    });
}

// Update
$(document).on('change','.inv-input', function(){

    let row = $(this).closest('tr');
    let id = $(this).data('id');

    let data = {
        id: id,
        available_rooms: row.find('[data-field="available_rooms"]').val(),
        price: row.find('[data-field="price"]').val(),
        two_person_price: row.find('[data-field="two_person_price"]').val(),
        three_person_price: row.find('[data-field="three_person_price"]').val(),
        breakfast_price: row.find('[data-field="breakfast_price"]').val(),
        _token: '{{ csrf_token() }}'
    };

    $.post('/api/inventory/update', data, function(res){
        if(res.success){
            
			
			
			// Row highlight (already you have)
			row.css('background','#d4edda');
			setTimeout(()=>row.css('background',''),800);

			// ✅ Show success message
			let msgBox = $('#successMsg');
			msgBox.text('Inventory updated successfully!');
			msgBox.removeClass('d-none');

			// Auto hide after 2 sec
			setTimeout(() => {
				msgBox.addClass('d-none');
			}, 2000);
			
			
        }
    });
});

loadInventory();
</script>
@endsection