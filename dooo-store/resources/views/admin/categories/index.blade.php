@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
<div class="page-head">
  <div><div class="crumb">Catalogue</div><h1>Categories</h1><p>Main categories are the shop's filter buttons and menu. Sub-categories (like Trousers › Linen Trousers &amp; Short) appear as a second row when the main one is chosen. Products in a sub-category also show under its main category.</p></div>
  <div class="actions"><button class="btn btn-primary" type="button" data-open="newCat"><x-i n="plus"/>Add category</button></div>
</div>

<section class="card">
  <div class="table-wrap">
    <table class="t">
      <thead><tr><th>Category</th><th>Description</th><th class="num">Products</th><th class="num">Order</th><th>Status</th><th class="num">Actions</th></tr></thead>
      <tbody>
      @forelse($categories as $c)
        <tr>
          <td @if($c->parent_id) style="padding-left:38px" @endif>@if($c->parent_id)<span class="muted">↳ {{ $c->parent?->name }} ›</span> @endif<b>{{ $c->name }}</b>@if($c->children_count)<span class="muted"> · {{ $c->children_count }} sub-{{ Str::plural('category', $c->children_count) }}</span>@endif<div class="muted">/shop?cat={{ urlencode($c->name) }}</div></td>
          <td class="muted" style="max-width:360px">{{ Str::limit($c->description, 110) ?: '—' }}</td>
          <td class="num"><a class="link" href="{{ route('admin.products.index', ['category' => $c->id]) }}">{{ $c->products_count }}</a></td>
          <td class="num">{{ $c->sort_order }}</td>
          <td><span class="badge {{ $c->is_active ? 's-active' : 's-hidden' }}">{{ $c->is_active ? 'Visible' : 'Hidden' }}</span></td>
          <td class="num"><div class="actions" style="justify-content:flex-end;flex-wrap:nowrap">
            <button class="btn btn-ghost xs" type="button" data-open="cat{{ $c->id }}"><x-i n="edit"/>Edit</button>
            <form method="post" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="Delete the “{{ $c->name }}” category? Its {{ $c->products_count }} products will be kept.">@csrf @method('DELETE')
              <button class="btn btn-danger xs icon-only" type="submit" aria-label="Delete {{ $c->name }}"><x-i n="trash"/></button></form>
          </div></td>
        </tr>
      @empty
        <tr><td colspan="6"><div class="empty"><x-i n="categories"/><b>No categories yet</b>Add one to group your products.</div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</section>

@foreach($categories->push(null) as $c)
  <dialog class="modal" id="{{ $c ? 'cat'.$c->id : 'newCat' }}">
    <form method="post" action="{{ $c ? route('admin.categories.update', $c) : route('admin.categories.store') }}">
      @csrf @if($c) @method('PUT') @endif
      <div class="modal-h"><h3>{{ $c ? 'Edit '.$c->name : 'New category' }}</h3><button type="button" class="btn btn-ghost xs icon-only" data-close-dialog aria-label="Close"><x-i n="x"/></button></div>
      <div class="modal-b" style="display:grid;gap:16px">
        <div class="f"><label>Name <i>*</i></label><input class="in" name="name" value="{{ $c?->name }}" required maxlength="80"></div>
        <div class="f"><label>Main category</label>
          <select class="in" name="parent_id" @disabled($c && $c->children_count)>
            <option value="">None: this is a main category</option>
            @foreach($mainCategories as $m)
              @continue($c && $m->id === $c->id)
              <option value="{{ $m->id }}" @selected($c?->parent_id === $m->id)>{{ $m->name }}</option>
            @endforeach
          </select>
          <span class="hint">{{ $c && $c->children_count ? 'This category has sub-categories, so it stays a main category.' : 'Pick one to make this a sub-category, e.g. Trousers.' }}</span></div>
        <div class="f"><label>Description</label><textarea class="in" name="description" rows="3" maxlength="500">{{ $c?->description }}</textarea><span class="hint">Shown under the title when customers filter the shop.</span></div>
        <div class="f"><label>Display order</label><input class="in" type="number" min="0" name="sort_order" value="{{ $c?->sort_order ?? 0 }}"></div>
        <label class="switch"><input type="checkbox" name="is_active" value="1" @checked($c ? $c->is_active : true)><span class="tr"></span><span><b>Visible in shop</b></span></label>
      </div>
      <div class="modal-f"><button type="button" class="btn btn-ghost sm" data-close-dialog>Cancel</button><button class="btn btn-primary sm" type="submit">{{ $c ? 'Save' : 'Add category' }}</button></div>
    </form>
  </dialog>
@endforeach
@endsection
