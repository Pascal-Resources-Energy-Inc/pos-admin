@extends('layouts.header')

@section('content')
<div class="container">
    <h2>Inventory Management</h2>
    <button class="btn btn-primary mb-3" id="btnAddProduct">Add Product</button>

    <!-- Product Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>SKU</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="productTable">
            @foreach($products as $product)
                <tr data-id="{{ $product->id }}">
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        @if($product->has_variants)
                            <ul>
                                @foreach($product->variants as $variant)
                                    <li>{{ $variant->variant_name }}: {{ $variant->stock }}</li>
                                @endforeach
                            </ul>
                        @else
                            {{ $product->stock }}
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-success btn-sm addStock" data-id="{{ $product->id }}">Add</button>
                        <button class="btn btn-danger btn-sm deductStock" data-id="{{ $product->id }}">Deduct</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- MODAL: Add Product -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="productForm">
        <div class="modal-body">
          @csrf
          <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="form-group">
            <label>SKU</label>
            <input type="text" name="sku" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" step="0.01" class="form-control" required>
          </div>

          <div class="form-group">
            <label>
              <input type="checkbox" id="hasVariants" name="has_variants"> This product has variants
            </label>
          </div>

          <!-- Stock field for non-variant products -->
          <div class="form-group" id="stockWrapper">
            <label>Initial Stock</label>
            <input type="number" name="stock" class="form-control">
          </div>

          <!-- Variants Section -->
          <div id="variantSection" style="display:none;">
            <label>Variants</label>
            <div id="variantList">
              <div class="form-row variant-item mb-2">
                <div class="col">
                  <input type="text" class="form-control" name="variants[0][name]" placeholder="Variant Name (e.g., Small, Red)">
                </div>
                <div class="col">
                  <input type="number" class="form-control" name="variants[0][stock]" placeholder="Stock">
                </div>
                <div class="col-auto">
                  <button type="button" class="btn btn-danger btnRemoveVariant">X</button>
                </div>
              </div>
            </div>
            <button type="button" class="btn btn-secondary btn-sm mt-2" id="btnAddVariant">Add Variant</button>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Product</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    let variantIndex = 1;

    // Show modal
    $('#btnAddProduct').click(function() {
        $('#productForm')[0].reset();
        $('#variantSection').hide();
        $('#stockWrapper').show();
        $('#productModal').modal('show');
    });

    // Toggle variants section
    $('#hasVariants').change(function() {
        if($(this).is(':checked')) {
            $('#variantSection').show();
            $('#stockWrapper').hide();
        } else {
            $('#variantSection').hide();
            $('#stockWrapper').show();
        }
    });

    // Add new variant field
    $('#btnAddVariant').click(function() {
        $('#variantList').append(`
            <div class="form-row variant-item mb-2">
                <div class="col">
                    <input type="text" class="form-control" name="variants[${variantIndex}][name]" placeholder="Variant Name (e.g., Large, Blue)">
                </div>
                <div class="col">
                    <input type="number" class="form-control" name="variants[${variantIndex}][stock]" placeholder="Stock">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-danger btnRemoveVariant">X</button>
                </div>
            </div>
        `);
        variantIndex++;
    });

    // Remove variant field
    $(document).on('click', '.btnRemoveVariant', function() {
        $(this).closest('.variant-item').remove();
    });

    // Submit form via AJAX
    $('#productForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("products.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    $('#productModal').modal('hide');
                    alert('Product added successfully!');
                    location.reload(); // refresh table
                }
            },
            error: function(xhr) {
                alert('An error occurred. Please check your input.');
            }
        });
    });

    // Add stock
    $(document).on('click', '.addStock', function() {
        var id = $(this).data('id');
        var qty = prompt("Enter quantity to add:");
        if(qty) {
            $.post('/products/' + id + '/add-stock', {
                _token: '{{ csrf_token() }}',
                quantity: qty
            }, function(response) {
                if(response.success) location.reload();
            });
        }
    });

    // Deduct stock
    $(document).on('click', '.deductStock', function() {
        var id = $(this).data('id');
        var qty = prompt("Enter quantity to deduct:");
        if(qty) {
            $.post('/products/' + id + '/deduct-stock', {
                _token: '{{ csrf_token() }}',
                quantity: qty
            }, function(response) {
                if(response.success) location.reload();
            });
        }
    });
});
</script>
@endsection
