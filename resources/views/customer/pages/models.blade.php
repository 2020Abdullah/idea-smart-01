<!-- model payment balance -->
<div class="modal modal-slide-in fade text-start modal-primary" id="PaymentBalance" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة دفعة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.payment') }}" class="formSubmit" method="POST">
                @csrf
                <input type="hidden" name="customer_id" class="customer_id">
                <div class="modal-body">
                    <div class="mb-1">
                        <label class="form-label">تاريخ الدفعة</label>
                        <input type="text" class="form-control dateForm" placeholder="تاريخ الدفعة" name="payment_date">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">من حساب</label>
                        <select name="warehouse_id" class="form-control warehouse_id">
                            <option value="">اختر الخزنة ...</option>
                            @foreach ($warehouse_list as $w)
                                <option value="{{ $w->id }}">{{ $w->name }}</option>              
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">المحفظة</label>
                        <select name="wallet_id" class="form-control wallet_id">
                            <option value="">...</option>
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">مبلغ الدفعة</label>
                        <input 
                            type="text"
                            class="form-control amount"
                            name="amount"
                            inputmode="decimal"
                            pattern="^\d+(\.\d{0,2})?$"
                            oninput="
                                this.value = this.value
                                .replace(/[^0-9.]/g, '')
                                .replace(/(\..*)\./g, '$1');
                            "
                            placeholder="0.00">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">البيان</label>
                        <textarea name="description" class="form-control" cols="5" rows="5"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">تأكيد العملية</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model edit payment -->
<div class="modal modal-slide-in fade text-start modal-primary" id="PaymentBalanceUpdate" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تعديل الدفعة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.payment.update') }}" class="formSubmit" method="POST">
                @csrf
                <input type="hidden" name="payment_id" class="payment_id">
                <input type="hidden" name="customer_id" value="{{ $customer->id }}" class="supplier_id">
                <div class="modal-body">
                    <div class="mb-1">
                        <label class="form-label">تاريخ الدفعة</label>
                        <input type="text" class="form-control payment_date dateForm" placeholder="تاريخ الدفعة" name="payment_date">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">مبلغ الدفعة</label>
                        <input 
                            type="text"
                            class="form-control amount"
                            name="amount"
                            inputmode="decimal"
                            pattern="^\d+(\.\d{0,2})?$"
                            oninput="
                                this.value = this.value
                                .replace(/[^0-9.]/g, '')
                                .replace(/(\..*)\./g, '$1');
                            "
                            placeholder="0.00">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">البيان</label>
                        <textarea name="description" class="form-control description" cols="5" rows="5"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">تأكيد العملية</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model delete payment -->
<div class="modal fade text-start modal-danger" id="PaymentDelete" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تنبيه !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.payment.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_id" class="payment_id">
                <input type="hidden" name="customer_id" value="{{ $customer->id }}" class="supplier_id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من حذف هذه الدفعة لا يمكن التراجع عن هذه العملية ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد العملية</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model delete invoice -->
<div class="modal fade text-start modal-danger" id="delInvoice" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.invoice.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="id" class="id">
                <input type="hidden" name="customer_id" class="customer_id">
                <div class="modal-body">
                    <label class="form-label">هل أنت متأكد من عمل مرتجع لهذه الفاتورة لا يمكن التراجع عن هذه العملية ؟</label>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect waves-float waves-light">تأكيد</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model export pdf -->
<div class="modal fade text-start modal-success" id="exportPdf" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحديد فترة كشف الحساب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.account.export') }}" class="formExportPdf" method="POST">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $customer->id }}" class="customer_id">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">من فترة</label>
                        <input type="text" class="form-control start_date dateForm" name="start_date" placeholder="من تاريخ" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">إلي فترة</label>
                        <input type="text" class="form-control end_date dateForm" name="end_date" placeholder="إلي تاريخ" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">تصدير الملف</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model change to active or non active  -->
<div class="modal fade text-start modal-success" id="offerStatueUpdate" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحديث حالة عرض السعر</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.offer.statue') }}" method="POST">
                @csrf
                <input type="hidden" name="offer_id" class="offer_id">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label"></label>
                        <select name="statue" class="form-select statue">
                            <option value="">-- اختر --</option>
                            <option value="1">مفتوح</option>
                            <option value="2">مغلق</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-success waves-effect waves-float waves-light">تحديث الحالة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- model delete offer  -->
<div class="modal fade text-start modal-danger" id="offerDelete" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تحذير !</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.offer.delete') }}" method="POST">
                @csrf
                <input type="hidden" name="offer_id" class="offer_id">
                <div class="modal-body">
                    <div class="mb-2">
                        <p>هل تريد بالفعل حذف هذا العرض ؟</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btnSubmit btn btn-danger waves-effect waves-float waves-light">تأكيد</button>
                </div>
            </form>
        </div>
    </div>
</div>
