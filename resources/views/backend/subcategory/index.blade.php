@extends('backend.master')

@section('title')
Sub Categories
@endsection()

@section('content')
<style type="text/css">
    #subCategoryImage {
        line-height: 1.3
    }
</style>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Sub Categories</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="{{ route('subcategory.index') }}">Sub Category</a></li>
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
            <h3 class="card-title">Create Sub Category</h3>
        </div>
        <form id="categoryForm" action="{{ route('subcategory.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="categorySelect">Select Category <span class="text-danger">*</span></label>
                            <select class="form-control select2" id="categorySelect" name="category_id" style="width: 100%;" required="">
                                <option value="" disabled selected>Select Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="subcategoryName">Sub Category Name</label>
                            <input type="text" class="form-control" id="subcategoryName" name="name" placeholder="Enter Sub Category Name" pattern="[A-Za-z\s/]+" title="Subcategory name should contain letters, spaces, or /." required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="subCategoryImage">
                                Sub Category Image 
                                <span class="text-danger">*</span>
                                <small class="text-danger">(Image size 415x365px for optimal layout.)</small>
                            </label>
                            <input type="file" name="subCategoryImage" id="subCategoryImage" class="form-control" title="Sub Category Image" accept="image/*" required="" onchange="checkFileSize(this);" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-danger">Reset</button>
            </div>
        </form>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Sub Category Report</h3>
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
                        <th>Sub Category</th>
                        <th>Image</th>
                        <th>Created At</th>
                        <th class="catalog-status-column">Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subCategories as $subcategory)
                    <tr data-catalog-status="{{ (int) $subcategory->isDeleted === 0 ? 'active' : 'inactive' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subcategory->category ? $subcategory->category->name : 'No Category Found' }}</td>
                        <td>
                            <a href="{{ (int) $subcategory->isDeleted === 0 ? url($subcategory->public_url) : route('subcategory.edit', $subcategory->id) }}" target="_blank" rel="noopener">
                                {{ $subcategory->name }}
                            </a>
                            @if((int) $subcategory->isDeleted !== 0)<span class="catalog-inactive-badge">Inactive</span>@endif
                        </td>
                        <td>
                            @if($subcategory->subCategoryImage)
                            <img src="{{ url($subcategory->subCategoryImage) }}" style="width: 100px;" />
                            @endif
                        </td>
                      <td>{{ optional($subcategory->created_at)->format('Y/m/d') }}</td>
                        <td>{!! (int) $subcategory->isDeleted === 0 ? '<span class="catalog-active-badge">Active</span>' : '<span class="catalog-inactive-badge">Inactive</span>' !!}</td>

                        <td>
                            <!-- Edit Button -->
                            <a href="javascript:void(0);" class="btn btn-success btn-sm" onclick="subCategoryEdit({{ $subcategory->id }});">
                                <i class="fas fa-edit"></i> <!-- Edit icon -->
                            </a>

                            <form action="{{ route('subcategory.toggle', $subcategory->id) }}" method="POST" class="d-inline js-catalog-status-form">
                                @csrf
                                <button type="submit" class="catalog-status-toggle {{ (int) $subcategory->isDeleted === 0 ? 'is-active' : 'is-inactive' }}" aria-label="{{ (int) $subcategory->isDeleted === 0 ? 'Active. Click to deactivate subcategory and connected items.' : 'Inactive. Click to activate subcategory and connected items.' }}" title="{{ (int) $subcategory->isDeleted === 0 ? 'Active' : 'Inactive' }}">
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

<div class="modal fade" id="modal-sub-category-edit" style="display: none;" aria-hidden="true">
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
            return !query || [data[1], data[2]].some(cell => normalizeCatalogSearch(cell).includes(query));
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
    
    const subCategoryEdit = (subCategoryId) => {
        $("#modal-sub-category-edit .modal-dialog .modal-content").load("{{ url('admin/subcategory/edit') }}/" + subCategoryId, function() {
            // Reinitialize select2 dropdowns after loading modal content
            $('#modal-sub-category-edit .select2').each(function() {
                $(this).select2({
                    dropdownParent: $(this).parent()
                });
            });
        });
        $('#modal-sub-category-edit').modal('show');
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
