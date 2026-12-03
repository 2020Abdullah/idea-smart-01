<!-- model Add profit -->
<div class="modal fade text-start modal-success" id="addItem" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة بند جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profit.item.store') }}" class="formSubmit" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">اسم البند</label>
                        <input type="text" class="form-control" name="name" placeholder="مثال: اصل الربح">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model edit profit -->
<div class="modal fade text-start modal-success" id="editItem" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تعديل البند</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profit.item.update') }}" class="formSubmit" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">اسم البند</label>
                        <input type="text" class="form-control name" name="name" placeholder="مثال: اصل الربح">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model delete profit -->
<div class="modal fade text-start modal-danger" id="delItem" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profit.item.delete') }}" class="submitDel" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف هذا البند سيتم حذف جميع الحركات المرتبطة بهذا البند أيضاً ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد الحذف</button>
                </div>
            </form>
        </div>
    </div>
</div>
