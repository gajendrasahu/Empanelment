
    @forelse($data as $order)
        <tr class="mpr-order-row">
            {{-- Serial number --}}
            <td class="mpr-serial v-top">
                <span class="mpr-serial-badge">{{ $loop->iteration }}</span>
            </td>

            {{-- Work order details --}}
            <td class="mpr-order-details v-top">
				@if($order->eoinumber)
                <div class="mpr-eoi-number">
                    <i class="fa fa-file-text-o"></i>
                    {{ $order->eoinumber }}
                </div>
				@endif
                <div class="mpr-date-info">
                    <span>
                        <i class="fa fa-calendar"></i>
                        <strong>Order Date :</strong>
                        {{ date('d-m-Y', strtotime($order->orderdate)) }}
                    </span>
                    <span>
                        <i class="fa fa-clock-o"></i>
                        <strong>Due Date:</strong>
                        {{ date('d-m-Y', strtotime($order->workorderduedate)) }}
                    </span>
                </div>

                <div class="mpr-order-number">
                    {{ $order->ordernumber }}
                </div>

                <div class="mpr-vendor-name">
                    <i class="fa fa-building-o"></i>
                    {{ $order->name }}
                </div>

                <div class="mpr-project-name"
                     title="{{ $order->project_name }}">
                    {{ $order->project_name }}
                </div>
            </td>

            {{-- Monthly MPR cards --}}
            <td class="mpr-months-cell">
                <div class="mpr-months-list">
                    @foreach($order->months as $month)
                        <button type="button"
                            class="mpr-month-card"
                            title="Open MPR resources for {{ $month['month_name'] }} {{ $month['year'] }}"
                            onclick="loadResources(
                                '{{ route('mpr.resources') }}',
                                '{{ Crypt::encrypt($order->orderid) }}',
                                {{ $month['mprid'] }},
                                {{ $month['month'] }},
                                {{ $month['year'] }}
                            )">

                            <span class="mpr-month-icon">
                                <i class="fa fa-calendar"></i>
                            </span>

                            <span class="mpr-month-name">
                                {{ $month['month_name'] }}
                            </span>

                            <span class="mpr-month-year">
                                {{ $month['year'] }}
                            </span>

                            <span class="mpr-month-status">
                                {{ $month['label'] }}
                            </span>

                            <span class="mpr-month-action">
                                <i class="fa fa-arrow-right"></i>
                            </span>
                        </button>
                    @endforeach
                </div>
            </td>
        </tr>

    @empty
	<tr>
		<td colspan="3" style="text-align:center; vertical-align:middle;">
			<div class="mpr-empty-state">
				<div class="mpr-empty-icon">
					<i class="fa fa-folder-open-o"></i>
				</div>
				<div class="mpr-empty-title">No MPR records found</div>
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
            <td colspan="3">
                <div class="mpr-pagination">
                    {{ $data->links('vendor.pagination.default') }}
                </div>
            </td>
        </tr>
    @endif

