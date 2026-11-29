@extends('layouts.admin')
@section('admin-content')
	<div class="row">
		<div class="col-sm-6">
			<h2>Gestion des liens</h2>
		</div>
		<div class="col-sm-6">
			<h2><a href="{{ route('admin.link.create') }}" ><button class="btn btn-pink float-end">Ajouter</button></a></h2>
		</div>
	</div>
	<table class="table table-sm table-hover">
		<thead>
            <tr>
                <th>Nom</th>
                <th>Lien</th>
                <th>Actions</th>
            </tr>
		</thead>
		<tbody>
			@foreach($links as $link)
				<tr>
					<td>{{ $link->linkName }}</td>
					<td class="text-break">{{ $link->link }}</td>
					<td>
						<a href="{{ route('admin.link.edit', $link->id) }}"><button class="btn btn-sm btn-warning">Éditer</button></a>
						{{ Aire::open()->route('admin.link.destroy', $link->id)->delete() }}
						    {{ Aire::submit('Supprimer')->addClass('btn-sm btn-danger eraser') }}
						{{ Aire::close() }}
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>
	{{ $links->links() }}
@endsection
