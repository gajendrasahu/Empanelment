<div class="table-responsive">
<table class="table-bordered mytable pd-10">

<tr class="bg-primary">
	<td colspan="2"></td>
	<td colspan="5" class="text-center">Invoice Amount Detail</td>
	<td colspan="2" class="text-center">Status</td>
	<td class="text-center"></td>
</tr>
<tr class="bg-primary">
	<td class="text-center no_wrap">S. No.</td>
	<td class="no_wrap">Invoice Detail</td>
	<td class="text-right no_wrap">Taxable</td>
	<td class="text-right no_wrap">Tax Value</td>
	<td class="text-right no_wrap">Net Invoice Value</td>
	<td class="text-right no_wrap">Paid</td>
	<td class="text-right no_wrap">Balance</td>
	<td class="text-center no_wrap">Verification</td>
	<td class="text-center no_wrap">Payment</td>
	<td class="text-center no_wrap"></td>
</tr>

<tbody>

@forelse($data as $invoice)
<tr class="mpr-order-row">

    {{-- Serial number --}}
    <td class="mpr-serial v-top">
        <span class="mpr-serial-badge">{{ $loop->iteration }}</span>
    </td>

    {{-- Invoice and work order details --}}
    <td class="mpr-order-details v-top">
        <div class="mpr-eoi-number">
            <i class="fa fa-file-text-o"></i>
            {{ date('d-m-Y', strtotime($invoice->invoice_date)) }}
        </div>

        <div class="mpr-order-number">
            {{ $invoice->invoice_number }}
        </div>

        <div class="mpr-date-info">
            <span>
                <i class="fa fa-calendar"></i>
                <strong>Order No:</strong>
                {{ $invoice->ordernumber }}
            </span>
            <span>
                <i class="fa fa-clock-o"></i>
                <strong>Order Date:</strong>
                {{ date('d-m-Y', strtotime($invoice->orderdate)) }}
            </span>
        </div>

        <a class="mpr-document-link"
           href="{{ route('view.uploadedfile', Crypt::encrypt($invoice->invoice_file)) }}"
           target="_blank"
           rel="noopener noreferrer"
           title="View invoice PDF"
           aria-label="View invoice PDF">
            <i class="fa fa-file-pdf-o"></i>
            <span>View Invoice</span>
        </a>
    </td>

    {{-- Taxable amount --}}
    <td class="text-right v-top">
        <span class="format-indian mpr-approved-amount"
              data-value="{{ $invoice->taxable_amount }}"></span>
    </td>

    {{-- Tax amount --}}
    <td class="text-right v-top">
        <span class="format-indian mpr-approved-amount"
              data-value="{{ $invoice->tax_value }}"></span>
    </td>

    {{-- Net invoice amount --}}
    <td class="text-right v-top">
        <span class="format-indian mpr-approved-amount mpr-approved-amount-highlight"
              data-value="{{ $invoice->net_invoice_value }}"></span>
    </td>

    {{-- Paid amount --}}
    <td class="text-right v-top">
        <span class="format-indian mpr-approved-amount mpr-approved-amount-highlight"
              data-value="{{ $invoice->net_paid_value }}"></span>
    </td>

    {{-- Balance amount --}}
    <td class="text-right v-top">
        <span class="format-indian mpr-approved-amount"
              data-value="{{ $invoice->net_balance_value }}"></span>
    </td>

    {{-- Finance status --}}
    <td class="text-center v-top no_wrap">
        @if($invoice->finance_status == 'Pending')
            <span class="mpr-month-status">
                <i class="fa fa-info-circle"></i>
                {{ $invoice->finance_status }}
            </span>
        @elseif($invoice->finance_status == 'Verified')
            <span class="mpr-month-status mpr-invoice-verified">
                <i class="fa fa-check-circle"></i>
                {{ $invoice->finance_status }}
            </span>
        @endif
    </td>

    {{-- Payment status --}}
    <td class="text-center v-top no_wrap">
        @if($invoice->payment_status == 'Unpaid')
            <span class="mpr-month-status">
                <i class="fa fa-info-circle"></i>
                {{ $invoice->payment_status }}
            </span>
        @else
            <span class="mpr-month-status mpr-invoice-verified">
                <i class="fa fa-check-circle"></i>
                {{ $invoice->payment_status }}
            </span>
        @endif
    </td>

    {{-- Invoice detail action --}}
    <td class="text-center v-top no_wrap">
            <button type="button"
                class="mpr-invoice-action"
                title="View invoice details"
                aria-label="View invoice details"
                onclick="getVendorInvoiceData(
                    '{{ route('vendor.invoice.detail') }}',
                    '{{ Crypt::encrypt($invoice->voucher_id) }}'
                )">
                <i class="fa fa-angle-double-right"></i>
            </button>
    </td>

</tr>
@empty

<tr>
    <td colspan="10" style="text-align:center; vertical-align:middle;">
        <div class="mpr-empty-state">
            <div class="mpr-empty-icon">
                <i class="fa fa-folder-open-o"></i>
            </div>
            <div class="mpr-empty-title">No invoice records found</div>
            <div class="mpr-empty-message">
                {!! __('messages.sorry') !!}
            </div>
        </div>
    </td>
</tr>

@endforelse

{{-- Pagination --}}
@if($data->count() > 0)
<tr class="mpr-pagination-row">
    <td colspan="10">
        <div class="mpr-pagination">
            {{ $data->links('vendor.pagination.default') }}
        </div>
    </td>
</tr>
@endif

</tbody>
</table>

</div>
<script>



document.querySelectorAll('.format-indian').forEach(function(el)
{
	el.style.fontWeight = 'bold';
	el.innerText = formatIndianNumber(el.dataset.value);
});

const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.onclick = function(event) {
                event.preventDefault(); // Prevent default link behavior
                const page = this.getAttribute('href').split('page=')[1]; // Extract page number from URL
                const url = '{{ route('vendor.invoiced.html') }}'; // URL generated by Laravel route
                loadData(page, url); // Call custom function with page number and URL
            };
        });

</script>