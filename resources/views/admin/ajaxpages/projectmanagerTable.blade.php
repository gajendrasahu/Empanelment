@php
$i = 1;
@endphp
@foreach ($data as $item)
    <tr class="mytr" id="item-{{ $i }}">
		<td>
		@if(!empty($item->pass_word))
			<input type="checkbox" name="credential_ids[]" value="{{$item->userid}}">
		@endif
		</td>
	
        <td style="width:30px; text-align:center;" nowrap>{{ $i++ }}</td>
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
        <td>{{ $item->mobilenumber }}</td>
        <td>{{ $item->email }}</td>
        <td>{{ $item->address }}</td>
        <td nowrap style="text-align: center; padding: 0px; ">
		@permission('update.projectmanager')
		<a href="{{ route('edit.projectmanager',Crypt::encrypt($item->departmentid)) }}" class="btn myfrmbtn smbtn">Edit</a>
		@endpermission
        </td>
    </tr>
@endforeach
@if($i == 1)
    <tr>
        <td colspan="7" style="text-align:center;">
            <br>
            @include('admin.body.actionmessage')
        </td>
    </tr>
@else
    <tr>
        <td colspan="7" style="text-align:right;">
            {{ $data->links('vendor.pagination.default') }}
        </td>
    </tr>
@endif

