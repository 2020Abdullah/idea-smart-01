<!-- model Add items -->
<div class="modal fade text-start modal-success" id="addItem" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة بند تكلفة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('expenses.item.store') }}" class="formSubmit" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">اسم البند</label>
                        <input type="text" class="form-control name" name="name" placeholder="مثال: ضرائب">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model edit item -->
<div class="modal fade text-start modal-success" id="editItem" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تعديل البند</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('expenses.item.update') }}" class="formSubmit" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">اسم البند</label>
                        <input type="text" class="form-control name" name="name" placeholder="مثال: نقل">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model delete item -->
<div class="modal fade text-start modal-danger" id="delItem" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('expenses.item.delete') }}" class="submitDel" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف هذا البند بالفعل ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد الحذف</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model payment -->
<div class="modal fade text-start modal-success" id="paymentModel" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('expenses.item.payment') }}" class="formSubmit" method="POST">
                @csrf
                <input type="hidden" class="expenseItemId" name="expenseItemId">
                <div class="modal-body">
                    <!-- اختيار الخزنة -->
                    <div class="mb-2">
                        <label class="form-label">اختر الخزنة *</label>
                        <select name="warehouse_id" class="form-control warehouse_id">
                            <option value="">-- اختر الخزنة --</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- اختيار محفظة -->
                    <div class="mb-2">
                        <label class="form-label">اختر محفظة *</label>
                        <select name="wallet_id" class="form-control wallet_id">
                            <option value="">...</option>
                        </select>
                    </div>

                    <!-- المبلغ -->
                    <div class="mb-2">
                        <label class="form-label">المبلغ *</label>
                        <input type="number" class="form-control amount" value="0" name="amount" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">البيان</label>
                        <textarea name="notes" class="form-control" cols="5" rows="5"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">
                        حفظ البيانات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
