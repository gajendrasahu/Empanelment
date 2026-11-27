@php
$i=1;
@endphp
@foreach($data as $item)
    <tr class="mytr" id="item-{{ $i }}">
		<td>
		@if(!empty($item->pass_word))
			<input type="checkbox" name="credential_ids[]" value="{{$item->userid}}">
		@endif
		</td>
        <td class="first-column-name">
			{{ $item->name }}
			@if(empty($item->pass_word))
				@if(!empty($item->officialemail))
				<button type="button" id="reSetBtn" class="width-200 right" onclick="reSetLink('{{$item->officialemail}}')">
					Send Password Re-Set Link
				</button>				
				@endif
			@endif
		</td>
        <td>{{ $item->officialemail }}</td>
    </tr>
@endforeach
@if($data->count()==0)
    <tr>
        <td colspan="3" style="text-align:center;">
            <br>
            @include('admin.body.actionmessage')
        </td>
    </tr>
@else
    <tr>
        <td colspan="3" style="text-align:right;">
            {{ $data->links('vendor.pagination.default') }}
        </td>
    </tr>
@endif
