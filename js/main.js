$(document).ready(function() {
    // Render a table with all products
    function renderTable() {
        $.getJSON('data.json', function(data) {
            const container = $('.all-products');
            container.empty(); // clear old table

            if (!data || data.length === 0) {
                container.html('<p class="text-muted">No products found yet.</p>');
                return;
            }

            let table = `
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>Product name</th>
                            <th>Quantity in stock</th>
                            <th>Price per item</th>
                            <th>Datetime submitted</th>
                            <th>Total value number</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            `;

            container.html(table);
            let tbody = container.find('tbody');
            let grandTotal = 0;

            data.forEach((item, index) => {
                let total = item.quantity * item.price;
                grandTotal += total;

                tbody.append(`
                    <tr data-index="${index}">
                        <td class="product-name">${item.name}</td>
                        <td class="product-quantity">${item.quantity}</td>
                        <td class="product-price">${item.price.toFixed(2)}</td>
                        <td class="product-date">${item.datetime}</td>
                        <td class="product-total">${total.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-sm btn-warning edit-btn">Edit</button>
                        </td>
                    </tr>
                `);
            });

            // Add total row
            let totalRow = `
                <tr class="fw-bold table-light">
                    <td colspan="4" class="text-end">Total:</td>
                    <td>${grandTotal.toFixed(2)}</td>
                    <td></td>
                </tr>
            `;
            tbody.append(totalRow);
        });
    }

    renderTable();

    // Add new product
    $('#product-form').submit(function(e) {
        e.preventDefault();

        let formData = {
            name: $('#productName').val(),
            quantity: $('#productQuantity').val(),
            price: $('#productPrice').val()
        };

        $.ajax({
            url: 'saveData.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#response')
                        .text(response.message)
                        .css('color', 'green');
                    $('#product-form')[0].reset();
                    renderTable(); // refresh
                } else {
                    $('#response')
                        .text('Error: ' + response.message)
                        .css('color', 'red');
                }
            },
            error: function(xhr, status, error) {
                $('#response')
                    .text('AJAX Error: ' + error)
                    .css('color', 'red');
            }
        });
    });

    // Edit product
    $(document).on('click', '.edit-btn', function() {
        let row = $(this).closest('tr');
        let index = row.data('index');

        let name = row.find('.product-name').text();
        let quantity = row.find('.product-quantity').text();
        let price = row.find('.product-price').text();

        row.html(`
            <td><input type="text" class="form-control form-control-sm edit-name" value="${name}"></td>
            <td><input type="number" class="form-control form-control-sm edit-quantity" value="${quantity}"></td>
            <td><input type="number" class="form-control form-control-sm edit-price" step="0.01" value="${price}"></td>
            <td>${row.find('.product-date').text()}</td>
            <td></td>
            <td>
                <button class="btn btn-sm btn-success save-btn">Save</button>
                <button class="btn btn-sm btn-secondary cancel-btn">Cancel</button>
            </td>
        `);
        row.attr('data-index', index);
    });

    // Save product after editing
    $(document).on('click', '.save-btn', function() {
        let row = $(this).closest('tr');
        let index = row.data('index');
        let newData = {
            index: index,
            name: row.find('.edit-name').val(),
            quantity: row.find('.edit-quantity').val(),
            price: row.find('.edit-price').val()
        };

        $.ajax({
            url: 'updateData.php',
            type: 'POST',
            data: newData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    renderTable();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                alert('AJAX Error: ' + error);
            }
        });
    });

    $(document).on('click', '.cancel-btn', function() {
        renderTable();
    });
});