
<div class="card">
    <div class="card-header">
        <h3 class="card-title">عروض الأسعار لـ {{ $customer->name }}</h3>
        <div class="card-action">
            <a href="{{ route('customer.offer.add', ['customer_id' => $customer->id]) }}" class="btn btn-info waves-effect waves-float waves-light">
                <i data-feather='check-circle'></i>
                <span>إنشاء عرض سعر</span>
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="offers-list d-flex flex-column gap-3">
            @forelse ($offers as $offer)
            <div class="offer-row d-flex flex-column flex-md-row align-content-sm-start align-content-md-center align-content-lg-center justify-content-between p-1 bg-white rounded-3 shadow-sm border ">

                <!-- البيانات -->
                <div class="offer-info text-start mb-2 mb-md-0 flex-grow-1">
                    <div class="top-line small text-secondary mb-1">
                        <span class="code">#{{ $offer->code }}</span>
                        <span class="date">{{ $offer->date }}</span>
                    </div>
                    <div class="customer fw-bold text-dark">{{ $offer->customer->name }}</div>
                    <div class="meta small text-muted">
                        بواسطة {{ $offer->user->name }} |
                        آخر تحديث: {{ $offer->updated_by->name ?? '—' }}
                    </div>
                </div>

                <!-- السعر والحالة + الأزرار -->
                <div class="d-flex">
                    <!-- السعر والحالة -->
                    <div class="offer-price-box text-center">
                        <div class="price fw-bold text-primary">{{ number_format($offer->final_total,2) }} EGP</div>
                        <div class="status px-2 py-1 rounded-pill mt-1 
                            {{ $offer->statue == 1 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                            {{ $offer->statue == 1 ? 'مفتوح' : 'مغلق' }}
                        </div>
                    </div>

                    <!-- الأزرار -->
                    <div class="offer-actions text-center">
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('customer.offer.show', ['code' => $offer->code]) }}">عرض</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.offer.edit', ['offer_id' => $offer->id ,'customer_id' => $customer->id]) }}">تعديل</a></li>
                                <li>
                                    <a class="dropdown-item statueUpdate" href="#" data-id="{{ $offer->id }}" data-statue="{{ $offer->statue }}" data-bs-toggle="modal" data-bs-target="#offerStatueUpdate">تغيير الحالة</a>
                                </li>
                                <li><a class="dropdown-item text-danger deleteBtn" href="#"  data-id="{{ $offer->id }}" data-bs-toggle="modal" data-bs-target="#offerDelete">حذف</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            @empty
                <p class="text-center text-muted py-5">لا توجد عروض</p>
            @endforelse
        </div>
    </div>
    <div class="card-footer">
        {{ $offers->links() }}
    </div>
</div>
