@extends('layouts.store')

@section('page', 'product')
@section('title', 'Product — dooo')
@section('description', 'dooo premium ladies\' wear. Fast islandwide delivery, inspect before you pay, easy exchanges.')

@section('content')
<section class="pd">
  <div class="wrap" id="pd"></div>
</section>

<section class="related" id="relatedWrap">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">Complete the look</span><h2>You may also love</h2></div>
      <a href="{{ url('shop') }}" class="btn btn-ghost" id="relatedAll">Shop all <svg><use href="#i-arrow"/></svg></a>
    </div>
    <div class="p-grid" id="related"></div>
  </div>
</section>
@endsection

@push('scripts')
<script nonce="{{ csp_nonce() }}">
@verbatim
(() => {
  const S = Store, { esc, fmt } = S;
  const root = document.getElementById("pd");
  const p = S.find(S.qs("id"));

  if (!p) {
    root.innerHTML = `<div class="empty" style="margin:40px 0"><svg><use href="#i-search"/></svg><h3>We couldn't find that piece</h3>
      <p>It may have sold out or the link may be incorrect.</p><a class="btn btn-primary" href="shop">Browse the collection</a></div>`;
    document.getElementById("relatedWrap").hidden = true;
    return;
  }

  const cat = p.cats[0] || "";
  const fabric = /linen/i.test(p.name) ? "Breathable linen fabric" : /cutlon/i.test(p.name) ? "Soft, easy-care cutlon fabric"
    : p.cats.includes("Trousers") ? "Premium suiting fabric with a smooth drape" : "Carefully selected premium fabric";
  const imgs = p.imgs && p.imgs.length ? p.imgs : [S.imgSrc(p)];
  const detailItem = (line) => {
    const i = line.indexOf(":");
    return i > 0 && i < 40 ? `<li><b>${esc(line.slice(0, i))}:</b> ${esc(line.slice(i + 1).trim())}</li>` : `<li>${esc(line)}</li>`;
  };
  const detailsHTML = p.details && p.details.length
    ? [...p.details.map(detailItem),
       p.colours ? `<li><b>Colours:</b> ${esc(p.colours.join(", "))}</li>` : "",
       `<li>Design number ${p.id}: quote it when contacting us</li>`].join("")
    : `<li>${fabric}</li>
          <li>Design number ${p.id}: quote it when contacting us</li>
          <li>${p.colours ? `${p.colours.length} colours: ${p.colours.join(", ")}` : "Colour as pictured"}</li>
          <li>Crafted with attention to detail for comfort and a flattering fit</li>`;
  const descHTML = String(p.desc || "").split(/\n\s*\n/).filter(Boolean).map((t) => `<p class="pd-desc">${esc(t)}</p>`).join("");
  document.title = `${p.name} — Design No ${p.id} — dooo`;
  document.querySelector('meta[name="description"]').content = `${p.name} (Design No ${p.id}) by dooo. ${p.desc}`;

  const sizes = S.sizesOf(p), small = sizes.filter((s) => !/^(38|40|42|44|46|2XL|3XL|4XL)$/.test(s)), large = sizes.filter((s) => !small.includes(s));
  const range = (list, unit) => list.length > 1 ? `${list[0]}${unit}–${list[list.length - 1]}${unit}` : `${list[0] || ""}${unit}`;
  const priceBands = p.price != null && p.priceLarge && large.length
    ? `<p style="margin-top:10px">Sizes ${range(small, S.isWaist(p) ? '"' : "")}: <b>${fmt(p.price)}</b> · Sizes ${range(large, S.isWaist(p) ? '"' : "")}: <b>${fmt(p.priceLarge)}</b></p>` : "";
  const sizeGuide = S.isWaist(p)
    ? `<p>Trouser sizes are your waist measurement in inches. Measure around your natural waist and choose the closest size.</p>
       <table class="size-table"><tr><th>Size</th>${sizes.slice(0, 5).map((s) => `<td>${s}"</td>`).join("")}</tr>
       ${sizes.length > 5 ? `<tr><th>Size</th>${sizes.slice(5).map((s) => `<td>${s}"</td>`).join("")}</tr>` : ""}</table>
       ${priceBands}<p style="margin-top:10px">The full size chart is in the product photos.</p>`
    : `<p>Available in ${sizes.join(", ")}. The size chart is in the product photos. Between sizes? Send us your bust, waist and hip measurements on WhatsApp and we'll recommend the right fit.</p>${priceBands}`;

  root.innerHTML = `
  <nav class="crumbs" aria-label="Breadcrumb"><a href="./">Home</a><span><a href="shop">Shop</a></span><span><a href="${S.catUrl(cat)}">${esc(cat)}</a></span><span>No. ${p.id}</span></nav>
  <div class="pd-grid">
    <div class="pd-media">
      <div class="pd-frame" id="frame">
        ${p.tag ? `<span class="tag">${esc(p.tag)}</span>` : ""}
        <img src="${esc(imgs[0])}" data-ph="Design No · ${p.id}" alt="${esc(p.name)}, design number ${p.id}" fetchpriority="high">
        <button class="p-wish" data-wish="${p.id}" aria-label="Save ${esc(p.name)}"><svg><use href="#i-heart"/></svg></button>
        ${imgs.length > 1 ? `<button class="pd-nav prev" type="button" data-step="-1" aria-label="Previous photo">‹</button><button class="pd-nav next" type="button" data-step="1" aria-label="Next photo">›</button><span class="pd-count" id="pdCount">1 / ${imgs.length}</span>` : ""}
      </div>
      ${imgs.length > 1 ? `<div class="pd-thumbs" id="thumbs">${imgs.map((src, i) => `<button type="button" data-i="${i}" class="${i ? "" : "on"}" aria-label="Photo ${i + 1} of ${imgs.length}"><img src="${esc(src)}" alt="" loading="lazy" decoding="async"></button>`).join("")}</div>` : ""}
    </div>
    <div class="pd-info">
      <div class="dn">Design No · ${p.id} · ${p.cats.join(" · ")}</div>
      <h1>${esc(p.name)}</h1>
      <div class="pd-price" id="price"></div>
      ${descHTML}
      <div id="opts">${S.optsHTML(p)}</div>
      <div class="opt-head" style="margin-top:6px"><span>Quantity</span></div>
      <div class="pd-buy">
        <div class="qty"><button type="button" id="qMinus" aria-label="Decrease quantity"><svg><use href="#i-minus"/></svg></button><output id="qty">1</output><button type="button" id="qPlus" aria-label="Increase quantity"><svg><use href="#i-plus"/></svg></button></div>
        <button class="btn btn-primary" id="addBag" type="button"><svg><use href="#i-bag"/></svg>Add to bag</button>
        <button class="wish-big" data-wish="${p.id}" aria-label="Save to wishlist"><svg><use href="#i-heart"/></svg></button>
      </div>
      <a class="btn btn-ghost pd-wa" id="waBuy" href="#" target="_blank" rel="noopener"><svg><use href="#i-wa"/></svg>Order on WhatsApp</a>
      <div class="pd-assure">
        <div><svg><use href="#i-truck"/></svg><span><b>Fast delivery</b>Islandwide across Sri Lanka</span></div>
        <div><svg><use href="#i-box"/></svg><span><b>Inspect first</b>Open &amp; check before paying</span></div>
        <div><svg><use href="#i-swap"/></svg><span><b>Easy exchanges</b>For size issues or defects</span></div>
        <div><svg><use href="#i-headset"/></svg><span><b>24/7 support</b>We're a message away</span></div>
      </div>
      <div class="pd-acc">
        <details open><summary>Details</summary><div class="acc-body"><ul>${detailsHTML}</ul></div></details>
        <details id="sizeGuide"><summary>Size guide</summary><div class="acc-body">${sizeGuide}</div></details>
        <details><summary>Delivery, returns &amp; guarantee</summary><div class="acc-body">
          <p>Fast islandwide delivery across Sri Lanka. Open and inspect your order before payment. Exchanges are available for size issues or product defects, and if you receive a damaged or incorrect item we offer a hassle-free exchange or money back on eligible purchases.</p>
          <p style="margin-top:10px"><a href="shipping" style="color:var(--green);border-bottom:1px solid var(--gold)">Read our shipping &amp; returns policy</a></p>
        </div></details>
      </div>
    </div>
  </div>`;

  /* price */
  const priceEl = document.getElementById("price");
  const showPrice = (size) => {
    if (p.price == null) { priceEl.innerHTML = `<span class="ask">Price on request</span><small>We'll confirm the price with your order</small>`; return; }
    const u = S.priceFor(p, size);
    priceEl.innerHTML = `${p.compare ? `<s>${fmt(p.compare)}</s>` : ""}${!size && p.from ? "From " : ""}${fmt(u)}${p.priceLarge && !size ? `<small>${fmt(p.priceLarge)} for ${S.largeLabel(p)}</small>` : ""}`;
  };
  showPrice(null);

  /* options + qty */
  const opts = document.getElementById("opts");
  let qty = 1;
  const qEl = document.getElementById("qty");
  const st = S.bindOpts(opts, p, (s) => { showPrice(s.size); updateWa(); });
  document.getElementById("qMinus").onclick = () => { qty = Math.max(1, qty - 1); qEl.textContent = qty; updateWa(); };
  document.getElementById("qPlus").onclick = () => { qty = Math.min(20, qty + 1); qEl.textContent = qty; updateWa(); };
  const wa = document.getElementById("waBuy");
  const updateWa = () => {
    wa.href = S.waLink(`Hi dooo! I'd like to order Design No ${p.id} — ${p.name}.\nSize: ${st.size || "__"}${p.colours ? `\nColour: ${st.colour || "__"}` : ""}\nQty: ${qty}`);
  };
  updateWa();
  document.getElementById("addBag").onclick = () => {
    if (!S.validOpts(opts, p, st)) return;
    S.Cart.add(p.id, st.size, st.colour, qty); S.buzz();
    S.toast(`Added ${qty > 1 ? qty + " × " : ""}Design No ${p.id} to your bag`);
    const b = document.getElementById("addBag");
    b.innerHTML = `<svg><use href="#i-check"/></svg>Added — view bag`;
    b.onclick = () => (location.href = "cart");
  };

  /* gallery: thumbnails, arrows, swipe */
  const frame = document.getElementById("frame"), img = frame.querySelector("img");
  let cur = 0;
  const show = (i) => {
    cur = (i + imgs.length) % imgs.length;
    img.src = imgs[cur];
    const c = document.getElementById("pdCount"); if (c) c.textContent = `${cur + 1} / ${imgs.length}`;
    document.querySelectorAll("#thumbs button").forEach((b, k) => { b.classList.toggle("on", k === cur); if (k === cur) b.scrollIntoView({ block: "nearest", inline: "nearest" }); });
  };
  if (imgs.length > 1) {
    document.getElementById("thumbs").addEventListener("click", (e) => { const b = e.target.closest("[data-i]"); if (b) show(+b.dataset.i); });
    frame.addEventListener("click", (e) => { const b = e.target.closest("[data-step]"); if (b) { e.stopPropagation(); show(cur + +b.dataset.step); } });
    let x0 = null;
    frame.addEventListener("touchstart", (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    frame.addEventListener("touchend", (e) => { if (x0 == null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) show(cur + (dx < 0 ? 1 : -1)); x0 = null; });
    addEventListener("keydown", (e) => { if (e.target.closest("input, textarea, select")) return; if (e.key === "ArrowRight") show(cur + 1); if (e.key === "ArrowLeft") show(cur - 1); });
  }

  /* zoom on hover (desktop) */
  if (matchMedia("(hover:hover)").matches) {
    frame.addEventListener("mousemove", (e) => {
      const r = frame.getBoundingClientRect();
      img.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
      frame.classList.add("zoom");
    });
    frame.addEventListener("mouseleave", () => frame.classList.remove("zoom"));
  }

  /* related */
  const rel = S.products.filter((x) => x.id !== p.id && x.cats.some((c) => p.cats.includes(c))).slice(0, 4);
  const fill = rel.length < 4 ? S.products.filter((x) => x.id !== p.id && !rel.includes(x)).slice(0, 4 - rel.length) : [];
  document.getElementById("related").innerHTML = [...rel, ...fill].map(S.card).join("");
  document.getElementById("relatedAll").href = S.catUrl(cat);
})();
@endverbatim
</script>
@endpush
