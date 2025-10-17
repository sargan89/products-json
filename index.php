<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <form name="product-form" class="product-form" id="product-form">
        <div class="mb-3">
            <label for="productName" class="form-label">Product name <span class="text-danger">*</span></label>
            <input type="text" name="productName" class="form-control" id="productName" required>
        </div>
        <div class="mb-3">
            <label for="productQuantity" class="form-label">Quantity in stock <span class="text-danger">*</span></label>
            <input type="number" name="productQuantity" class="form-control" id="productQuantity" required>
        </div>
        <div class="mb-3">
            <label for="productPrice" class="form-label">Price per item <span class="text-danger">*</span></label>
            <input type="number" name="productPrice" class="form-control" id="productPrice" min="0" step="0.01" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <div class="mt-5 mb-5" id="response"></div>

    <div class="all-products"></div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="js/main.js"></script>
</body>
</html>