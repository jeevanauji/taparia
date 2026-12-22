@extends('backend.master')

@section('title')
Categories
@endsection()

@section('content')
<style type="text/css">
    #categoryImage {
        line-height: 1.3
    }
</style>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Categories</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('category.index') }}">Category</a></li>
                </ol>
            </div>
        </div>
        @include('backend.layout.alert')
    </div><!-- /.container-fluid -->
</section>

<!-- Main content -->
<section class="content">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"> Create Category</h3>
        </div>
        <form id="categoryForm"  action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="categoryName">Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="category_name" name="name" placeholder="Enter category name" pattern="[A-Za-z\s/]+" title="Category name should contain letters, spaces, or /." required="" />
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="categoryImage">
                                Category Image 
                                <span class="text-danger">*</span>
                                <small class="text-danger">(Image size 415x365px for optimal layout.)</small>
                            </label>
                            <input type="file" name="categoryImage" id="categoryImage" class="form-control" title="Category Image" accept="image/*" required="" onchange="checkFileSize(this);" />
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-danger mx-3">Reset</button>
                </div>
            </div>
        </form>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Category Report</h3>
            <div class="card-tools">
                <label class="mb-0 mr-2" for="catalogStatusFilter">Status</label>
                <select id="catalogStatusFilter" class="form-control form-control-sm d-inline-block" style="width:auto;">
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="all">All</option>
                </select>
            </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body ">
            <table id="example1" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sr.</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Created At</th>
                        <th class="catalog-status-column">Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($categories as $category)
                <tr data-catalog-status="{{ (int) $category->isDeleted === 0 ? 'active' : 'inactive' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <a href="{{ (int) $category->isDeleted === 0 ? url($category->public_url) : route('category.edit', $category->id) }}" target="_blank" rel="noopener">
                            {{ $category->name }}
                        </a>
                        @if((int) $category->isDeleted !== 0)<span class="catalog-inactive-badge">Inactive</span>@endif
                    </td>
                    <td>
                        @if($category->categoryImage)
                        <img src="{{ url($category->categoryImage) }}" style="width: 100px;" />
                        @endif
                    </td>
                    <td>{{ $category->created_at->format('d/m/Y') }}</td>
                    <td>{!! (int) $category->isDeleted === 0 ? '<span class="catalog-active-badge">Active</span>' : '<span class="catalog-inactive-badge">Inactive</span>' !!}</td>
                    <td>
                        <!-- Edit Button -->
                        <a href="javascript:void(0);" class="btn btn-success btn-sm" onclick="categoryEdit({{ $category->id }});">
                            <i class="fas fa-edit"></i> <!-- Edit icon -->
                        </a>

                        <form action="{{ route('category.toggle', $category->id) }}" method="POST" class="d-inline js-catalog-status-form">
                            @csrf
                            <button type="submit" class="catalog-status-toggle {{ (int) $category->isDeleted === 0 ? 'is-active' : 'is-inactive' }}" aria-label="{{ (int) $category->isDeleted === 0 ? 'Active. Click to deactivate category and connected items.' : 'Inactive. Click to activate category and connected items.' }}" title="{{ (int) $category->isDeleted === 0 ? 'Active' : 'Inactive' }}">
                                <span class="toggle-knob" aria-hidden="true"></span>
                            </button>
                        </form>
                    </td>

                    <!-- Actions for edit and delete can be added here -->
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>    
</section>

<div class="modal fade" id="modal-category-edit" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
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
            return !query || normalizeCatalogSearch(data[1]).includes(query);
        });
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
    
    const categoryEdit = (categoryId) => {
        $("#modal-category-edit .modal-dialog .modal-content").load("{{ url('admin/category/edit') }}/" + categoryId);
        $('#modal-category-edit').modal('show');
    };
    
    function checkFileSize(input) {
        const maxSize = 512 * 1024;
        const file = input.files[0];
      
        if (file && file.size > maxSize) {
            alert("The file size exceeds 512 KB. Please select a smaller file.");
            input.value = "";
        }
    }
</script>
@endsection()
