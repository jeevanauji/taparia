@extends('backend.master')

@section('title')
Products
@endsection()

@section('content')
<style type="text/css">
    .product-overview table {
        width: 100% !important;
        overflow-x: auto;
    }
</style>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Products</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('products.index') }}">Products</a></li>
                </ol>
            </div>
        </div>

        @include('backend.layout.alert')
    </div><!-- /.container-fluid -->
</section>

<!-- Main content -->
<section class="content">
    <div class="card">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title">Products Report</h3>
            <div class="card-tools ml-3">
                <label class="mb-0 mr-2" for="catalogStatusFilter">Status</label>
                <select id="catalogStatusFilter" class="form-control form-control-sm d-inline-block" style="width:auto;">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="all">All</option>
                </select>
            </div>
            <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm ml-auto">
                <i class="fas fa-plus"></i> Create
            </a>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <table id="example1" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sr.</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Child Sub Category</th>
                        <th>Product name</th>
                        <th>Created At</th>
                        <th class="catalog-status-column">Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr data-catalog-status="{{ (int) $product->isDeleted === 0 ? 'active' : 'inactive' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ optional($product->category)->name ?? 'No Category Found' }}</td>
                        <td>{{ optional($product->subCategory)->name ?? 'No Sub Category Found' }}</td>                        
                        <td>{{ optional($product->childSubCategory)->name ?? 'No Child Sub Category Found' }}</td>                        
                        <td>
                            <a href="{{ (int) $product->isDeleted === 0 ? url($product->public_url) : route('product.edit', $product->id) }}" target="_blank" rel="noopener">
                                {{ $product->productName }}
                            </a>
                            @if((int) $product->isDeleted !== 0)<span class="catalog-inactive-badge">Inactive</span>@endif
                        </td>
                        <td>{{ $product->created_at->format('d/m/Y') }}</td>
                        <td>{!! (int) $product->isDeleted === 0 ? '<span class="catalog-active-badge">Active</span>' : '<span class="catalog-inactive-badge">Inactive</span>' !!}</td>
                        <td>
                            <a href="{{ url('admin/product/edit/' . $product->id) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm" onclick="getProductInfo({{ $product->id }});">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('product.toggle', $product->id) }}" method="POST" class="d-inline js-catalog-status-form">
                                @csrf
                                <button type="submit" class="catalog-status-toggle {{ (int) $product->isDeleted === 0 ? 'is-active' : 'is-inactive' }}" aria-label="{{ (int) $product->isDeleted === 0 ? 'Active. Click to deactivate product.' : 'Inactive. Click to activate product.' }}" title="{{ (int) $product->isDeleted === 0 ? 'Active' : 'Inactive' }}">
                                    <span class="toggle-knob" aria-hidden="true"></span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
</section>

<div class="modal fade" id="modal-product-info" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

@endsection()

@section('javaScript')
<script type="text/javascript">
    $(function () {
        const catalogTable = $("#example1").DataTable({
            "responsive": true, "lengthChange": true, "autoWidth": false,
            //"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        });
        catalogTable.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        let catalogSearchQuery = '';
        const normalizeCatalogSearch = value => String(value || '').toLowerCase().replace(/[\s\/\-&]/g, '');
        $.fn.dataTable.ext.search.push(function(settings, data) {
            if (settings.nTable.id !== 'example1') return true;
            const query = catalogSearchQuery;
            return !query || [data[1], data[2], data[3], data[4]].some(cell => normalizeCatalogSearch(cell).includes(query));
        });
        
        $('.select2').select2();
        $('#catalogStatusFilter').on('change', function() {
            const value = this.value;
            const statusColumn = $('#example1 thead th.catalog-status-column').index();
            catalogTable.column(statusColumn).search(value === 'all' ? '' : '^' + value + '$', true, false).draw();
        }).trigger('change');
        $('#example1_filter input').off('keyup.DT search.DT input.DT paste.DT cut.DT mouseup').on('input.catalogSearch search.catalogSearch', function() {
            const searching = $.trim(this.value) !== '';
            const statusColumn = $('#example1 thead th.catalog-status-column').index();
            catalogSearchQuery = normalizeCatalogSearch(this.value);
            $('#catalogStatusFilter').val(searching ? 'all' : 'active');
            catalogTable.column(statusColumn).search(searching ? '' : '^active$', true, false).draw();
        });
    });
    
    const getProductInfo = (productId) => {
        $("#modal-product-info .modal-dialog .modal-content").load("{{ url('admin/product/info') }}/" + productId);
        $('#modal-product-info').modal('show');
    };
</script>
@endsection()
