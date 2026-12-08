{meta_html assets 'summernote'}


<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-clipboard me-1"></i>
            To Do List
        </h3>

        <div class="card-tools">
            <ul class="pagination pagination-sm">
                <li class="page-item"><a href="#" class="page-link">&laquo;</a></li>
                <li class="page-item"><a href="#" class="page-link">1</a></li>
                <li class="page-item"><a href="#" class="page-link">2</a></li>
                <li class="page-item"><a href="#" class="page-link">3</a></li>
                <li class="page-item"><a href="#" class="page-link">&raquo;</a></li>
            </ul>
        </div>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <ul class="todo-list" data-widget="todo-list">
            <li>
                <!-- drag handle -->
                <span class="handle">
                      <i class="bi bi-three-dots-vertical"></i>
                      <i class="bi bi-three-dots-vertical"></i>
                    </span>
                <!-- checkbox -->
                <div  class="form-check d-inline ms-2">
                    <input type="checkbox" value="" name="todo1" id="todoCheck1">
                    <label for="todoCheck1"></label>
                </div>
                <!-- todo text -->
                <span class="text">Design a nice theme</span>
                <!-- Emphasis label -->
                <small class="badge text-bg-danger"><i class="bi bi-clock"></i> 2 mins</small>
                <!-- General tools such as edit or delete-->
                <div class="tools">
                    <i class="bi bi-pencil"></i>
                    <i class="bi bi-trash"></i>
                </div>
            </li>
            <li>
                    <span class="handle">
                      <i class="bi bi-three-dots-vertical"></i>
                      <i class="bi bi-three-dots-vertical"></i>
                    </span>
                <div  class="form-check d-inline ms-2">
                    <input type="checkbox" value="" name="todo2" id="todoCheck2" checked>
                    <label for="todoCheck2"></label>
                </div>
                <span class="text">Make the theme responsive</span>
                <small class="badge text-bg-info"><i class="bi bi-clock"></i> 4 hours</small>
                <div class="tools">
                    <i class="bi bi-pencil"></i>
                    <i class="bi bi-trash"></i>
                </div>
            </li>
            <li>
                    <span class="handle">
                      <i class="bi bi-three-dots-vertical"></i>
                      <i class="bi bi-three-dots-vertical"></i>
                    </span>
                <div  class="form-check d-inline ms-2">
                    <input type="checkbox" value="" name="todo3" id="todoCheck3">
                    <label for="todoCheck3"></label>
                </div>
                <span class="text">Let theme shine like a star</span>
                <small class="badge text-bg-warning"><i class="bi bi-clock"></i> 1 day</small>
                <div class="tools">
                    <i class="bi bi-pencil"></i>
                    <i class="bi bi-trash"></i>
                </div>
            </li>
            <li>
                    <span class="handle">
                      <i class="bi bi-three-dots-vertical"></i>
                      <i class="bi bi-three-dots-vertical"></i>
                    </span>
                <div  class="form-check d-inline ms-2">
                    <input type="checkbox" value="" name="todo4" id="todoCheck4">
                    <label for="todoCheck4"></label>
                </div>
                <span class="text">Let theme shine like a star</span>
                <small class="badge text-bg-success"><i class="bi bi-clock"></i> 3 days</small>
                <div class="tools">
                    <i class="bi bi-pencil"></i>
                    <i class="bi bi-trash"></i>
                </div>
            </li>
            <li>
                    <span class="handle">
                      <i class="bi bi-three-dots-vertical"></i>
                      <i class="bi bi-three-dots-vertical"></i>
                    </span>
                <div  class="form-check d-inline ms-2">
                    <input type="checkbox" value="" name="todo5" id="todoCheck5">
                    <label for="todoCheck5"></label>
                </div>
                <span class="text">Check your messages and notifications</span>
                <small class="badge text-bg-primary"><i class="bi bi-clock"></i> 1 week</small>
                <div class="tools">
                    <i class="bi bi-pencil"></i>
                    <i class="bi bi-trash"></i>
                </div>
            </li>
            <li>
                    <span class="handle">
                      <i class="bi bi-three-dots-vertical"></i>
                      <i class="bi bi-three-dots-vertical"></i>
                    </span>
                <div  class="form-check d-inline ms-2">
                    <input type="checkbox" value="" name="todo6" id="todoCheck6">
                    <label for="todoCheck6"></label>
                </div>
                <span class="text">Let theme shine like a star</span>
                <small class="badge text-bg-secondary"><i class="bi bi-clock"></i> 1 month</small>
                <div class="tools">
                    <i class="bi bi-pencil"></i>
                    <i class="bi bi-trash"></i>
                </div>
            </li>
        </ul>
    </div>
    <!-- /.card-body -->
    <div class="card-footer clearfix">
        <button type="button" class="btn btn-primary float-end"><i class="bi bi-plus"></i> Add item</button>
    </div>
</div>
