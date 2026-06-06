@extends('layouts.marketing')
@section('title', 'Live Menu Demo — Mata3em')

@section('head')
<style>
  /* Dark luxury menu theme */
  :root {
    --gold: #b8960c; --gold2: #d4ab10;
    --dm: #0f0e0c;  --dm2: #161614; --dm3: #1e1c18;
    --dm4: #2a2720; --text-d: #e8e0cc; --muted-d: #8a8070;
  }
  .demo-wrap { background: var(--dm); min-height: 100vh; }
  @keyframes floatChef { 0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)} }
  @keyframes barLoad   { 0%{width:0}60%{width:75%}100%{width:100%,opacity:0} }
  @keyframes dotP { 0%,100%{opacity:.25;transform:scale(.7)}50%{opacity:1;transform:scale(1.15)} }
</style>
@endsection

@section('content')
<div class="demo-wrap">

  <!-- DEMO HERO -->
  <section class="relative overflow-hidden py-12 sm:py-16 lg:py-24" style="background:#0f0e0c">
    <div class="absolute rounded-full opacity-15"
         style="width:400px;height:400px;background:#b8960c;filter:blur(100px);top:-100px;right:-60px"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-8"
           style="background:rgba(184,150,12,0.15);border:0.5px solid rgba(184,150,12,0.3)">
        <span class="w-2 h-2 rounded-full" style="background:#b8960c;animation:dotP 1.5s infinite"></span>
        <span style="color:#d4ab10;font-size:12px;font-weight:500">Interactive live demo — try it yourself</span>
      </div>
      <h1 class="font-black mb-6 text-white" style="font-size:clamp(32px,5vw,60px);line-height:1.1">
        See your menu come to life
      </h1>
      <p style="color:#8a8070;font-size:18px;line-height:1.7;max-width:600px;margin:0 auto 32px">
        This is exactly what your customers see when they scan your QR code.
        Tap items, add to cart, and see how the WhatsApp order works.
      </p>

      <!-- Device toggle -->
      <div x-data="{ device: 'mobile' }"
           class="flex flex-col items-center mb-12">
        <div class="flex p-1 rounded-full" style="background:#1e1c18;border:0.5px solid #2a2720">
          <button @click="device='mobile'"
                  :class="device==='mobile' ? 'text-white' : 'text-gray-600 hover:text-gray-400'"
                  class="px-5 py-2.5 rounded-full text-sm font-medium transition-all"
                  :style="device==='mobile' ? 'background:#e8470a' : ''">
            📱 Mobile
          </button>
          <button @click="device='tablet'"
                  :class="device==='tablet' ? 'text-white' : 'text-gray-600 hover:text-gray-400'"
                  class="px-5 py-2.5 rounded-full text-sm font-medium transition-all"
                  :style="device==='tablet' ? 'background:#e8470a' : ''">
            📟 Tablet
          </button>
        </div>

        <!-- DEMO APP FRAME -->
        <div class="mt-12 flex justify-center w-full" x-show="true">
          <div :class="device==='mobile' ? 'max-w-sm w-full' : 'max-w-2xl w-full'"
               class="transition-all duration-500 mx-auto">

            <!-- Device outer frame -->
            <div :style="device==='mobile'
                  ? 'background:#1a1a1a;border-radius:36px;border:2px solid #333;padding:10px;box-shadow:0 40px 80px rgba(0,0,0,0.7)'
                  : 'background:#1a1a1a;border-radius:20px;border:2px solid #333;padding:10px;box-shadow:0 40px 80px rgba(0,0,0,0.7)'">

              <!-- Screen -->
              <div style="background:#0f0e0c;border-radius:inherit;overflow:hidden;position:relative"
                   :style="device==='mobile' ? 'border-radius:28px' : 'border-radius:12px'">

                <!-- MENU APP UI -->
                <div x-data="menuApp()" style="font-family:'Inter',sans-serif">

                  <!-- App header -->
                  <div style="background:#0f0e0c;border-bottom:0.5px solid #2e2b23;position:sticky;top:0;z-index:20">
                    <!-- Restaurant hero -->
                    <div style="background:#1a0a03;padding:20px 16px 16px;position:relative;overflow:hidden">
                      <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 80% 50%,rgba(184,150,12,0.2),transparent 70%)"></div>
                      <div style="display:flex;align-items:center;gap:12px;position:relative;z-index:1">
                        <div style="width:52px;height:52px;border-radius:50%;background:#b8960c;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,0.2);overflow:hidden">
                          <img src="{{ asset('images/mata3em_chef.png') }}"
                               alt="Logo"
                               style="height:44px;width:auto;object-fit:contain;filter:brightness(0) invert(1)">
                        </div>
                        <div style="flex:1">
                          <div style="color:#e8e0cc;font-size:17px;font-weight:600">Maison Dorée</div>
                          <div style="color:rgba(255,255,255,0.45);font-size:12px;margin-top:2px">Fine Dining · Beirut · Table 4</div>
                          <div style="display:inline-flex;align-items:center;gap:4px;background:rgba(34,197,94,0.15);border:0.5px solid rgba(34,197,94,0.3);color:#4ade80;font-size:11px;padding:2px 8px;border-radius:99px;margin-top:5px">
                            <span style="width:5px;height:5px;border-radius:50%;background:#4ade80"></span>
                            Open until midnight
                          </div>
                        </div>
                        <button style="background:rgba(37,211,102,0.12);border:0.5px solid rgba(37,211,102,0.25);color:#4ade80;padding:8px 12px;border-radius:99px;font-size:12px;font-weight:500;display:flex;align-items:center;gap:5px;cursor:pointer"
                                @click="openWhatsApp()">
                          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Order
                        </button>
                      </div>
                    </div>
                    <!-- Category tabs -->
                    <div style="display:flex;gap:0;overflow-x:auto;scrollbar-width:none;border-bottom:0.5px solid #2e2b23">
                      <template x-for="(cat,i) in categories" :key="i">
                        <button @click="activeCategory = i"
                                :style="activeCategory===i
                                  ? 'color:#b8960c;border-bottom:2px solid #b8960c'
                                  : 'color:#8a8070;border-bottom:2px solid transparent'"
                                style="flex-shrink:0;padding:12px 18px;font-size:13px;font-weight:500;background:none;border-top:none;border-left:none;border-right:none;cursor:pointer;letter-spacing:0.02em;transition:all 0.15s"
                                x-text="cat.name">
                        </button>
                      </template>
                    </div>
                  </div>

                  <!-- Specials strip -->
                  <div style="padding:16px 16px 8px">
                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:12px">
                      <i class="ti ti-flame" style="color:#b8960c;font-size:14px" aria-hidden="true"></i>
                      <span style="font-size:12px;color:#8a8070;font-weight:500">Chef's specials</span>
                    </div>
                    <div style="display:flex;gap:10px;overflow-x:auto;scrollbar-width:none;padding-bottom:4px">
                      <template x-for="item in featuredItems" :key="item.id">
                        <div @click="openModal(item)"
                             style="flex-shrink:0;width:130px;background:#161614;border:0.5px solid #2e2b23;border-radius:12px;overflow:hidden;cursor:pointer">
                          <div style="height:72px;display:flex;align-items:center;justify-content:center;font-size:28px;position:relative"
                               :style="`background:${item.bg}`">
                            <span x-text="item.emoji"></span>
                            <div style="position:absolute;top:6px;left:6px;background:#b8960c;color:#0f0e0c;font-size:9px;font-weight:600;padding:2px 6px;border-radius:99px" x-text="item.badge"></div>
                          </div>
                          <div style="padding:8px">
                            <div style="font-size:12px;font-weight:500;color:#e8e0cc" x-text="item.name"></div>
                            <div style="font-size:13px;color:#b8960c;font-weight:600;margin-top:2px" x-text="item.price"></div>
                          </div>
                        </div>
                      </template>
                    </div>
                  </div>

                  <!-- Section divider -->
                  <div style="display:flex;align-items:center;gap:10px;padding:8px 16px 12px">
                    <div style="flex:1;height:0.5px;background:#2e2b23"></div>
                    <span style="color:#b8960c;font-size:10px;letter-spacing:0.15em;white-space:nowrap" x-text="categories[activeCategory]?.name?.toUpperCase()"></span>
                    <div style="flex:1;height:0.5px;background:#2e2b23"></div>
                  </div>

                  <!-- Items list -->
                  <div style="padding:0 16px 100px">
                    <template x-for="item in currentItems" :key="item.id">
                      <div @click="openModal(item)"
                           style="display:flex;gap:12px;padding:14px;background:#161614;border:0.5px solid #2e2b23;border-radius:14px;margin-bottom:10px;cursor:pointer;transition:border-color 0.15s"
                           @mouseenter="$el.style.borderColor='#b8960c'"
                           @mouseleave="$el.style.borderColor='#2e2b23'">
                        <div style="width:82px;height:82px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:32px;flex-shrink:0;border:0.5px solid #2a2720"
                             :style="`background:${item.bg}`" x-text="item.emoji"></div>
                        <div style="flex:1;min-width:0">
                          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:6px;margin-bottom:3px">
                            <div style="font-size:14px;font-weight:500;color:#e8e0cc;line-height:1.3" x-text="item.name"></div>
                            <div x-show="item.badge" style="background:#2a2720;border:0.5px solid #b8960c;color:#b8960c;font-size:9px;padding:2px 6px;border-radius:99px;white-space:nowrap;flex-shrink:0" x-text="item.badge"></div>
                          </div>
                          <div style="font-size:12px;color:#5a5248;line-height:1.5;margin-bottom:8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden" x-text="item.desc"></div>
                          <div style="display:flex;align-items:center;justify-content:space-between">
                            <div style="display:flex;align-items:baseline;gap:6px">
                              <span x-show="item.oldPrice" style="font-size:12px;color:#3a3530;text-decoration:line-through" x-text="item.oldPrice"></span>
                              <span style="font-size:15px;font-weight:500;color:#b8960c" x-text="item.price"></span>
                            </div>
                            <div x-show="cartQty(item.id) === 0">
                              <button @click.stop="addToCart(item)"
                                      style="width:30px;height:30px;border-radius:50%;background:#b8960c;border:none;color:#0f0e0c;font-size:20px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-weight:500;line-height:1">+</button>
                            </div>
                            <div x-show="cartQty(item.id) > 0" style="display:flex;align-items:center;gap:8px">
                              <button @click.stop="removeFromCart(item.id)"
                                      style="width:26px;height:26px;border-radius:50%;border:0.5px solid #3a3520;background:#2a2720;color:#e8e0cc;font-size:15px;display:flex;align-items:center;justify-content:center;cursor:pointer">−</button>
                              <span style="font-size:13px;font-weight:500;color:#b8960c;min-width:14px;text-align:center" x-text="cartQty(item.id)"></span>
                              <button @click.stop="addToCart(item)"
                                      style="width:26px;height:26px;border-radius:50%;border:0.5px solid #b8960c;background:#b8960c;color:#0f0e0c;font-size:15px;display:flex;align-items:center;justify-content:center;cursor:pointer">+</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </template>
                  </div>

                  <!-- Sticky cart bar -->
                  <div x-show="cartTotal > 0"
                       x-transition
                       style="position:sticky;bottom:0;background:#161614;border-top:0.5px solid #2e2b23;padding:12px 16px">
                    <button @click="orderWhatsApp()"
                            style="width:100%;padding:14px 20px;background:#b8960c;color:#0f0e0c;border:none;border-radius:12px;font-size:15px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:space-between;letter-spacing:0.01em">
                      <div style="display:flex;align-items:center;gap:10px">
                        <i class="ti ti-shopping-bag" aria-hidden="true"></i>
                        <span x-text="`${cartCount} item${cartCount > 1 ? 's' : ''}`"></span>
                        <span style="background:rgba(0,0,0,0.15);border-radius:99px;padding:2px 8px;font-size:12px" x-text="cartCount"></span>
                      </div>
                      <span x-text="`$${cartTotal.toFixed(2)}`"></span>
                    </button>
                  </div>

                  <!-- Item modal -->
                  <div x-show="selectedItem"
                       x-transition:enter="transition ease-out duration-200"
                       x-transition:enter-start="opacity-0"
                       x-transition:enter-end="opacity-100"
                       style="position:absolute;inset:0;background:rgba(0,0,0,0.7);z-index:50;display:flex;align-items:flex-end"
                       @click.self="selectedItem = null">
                    <div style="background:#161614;border-radius:20px 20px 0 0;width:100%;border-top:0.5px solid #2e2b23;max-height:90%"
                         x-show="selectedItem">
                      <div style="height:180px;display:flex;align-items:center;justify-content:center;position:relative;background:#131210;border-radius:20px 20px 0 0"
                           :style="selectedItem ? `background:${selectedItem.bg}` : ''">
                        <button @click="selectedItem = null"
                                style="position:absolute;top:14px;right:14px;width:32px;height:32px;border-radius:50%;background:rgba(0,0,0,0.5);border:0.5px solid #2a2720;color:#a89e88;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:1">
                          <i class="ti ti-x" aria-hidden="true"></i>
                        </button>
                        <span style="font-size:72px" x-text="selectedItem?.emoji"></span>
                      </div>
                      <div style="padding:20px;overflow-y:auto;max-height:400px">
                        <div style="font-size:20px;font-weight:600;color:#e8e0cc;margin-bottom:5px" x-text="selectedItem?.name"></div>
                        <div style="font-size:13px;color:#8a8070;line-height:1.7;margin-bottom:14px" x-text="selectedItem?.desc"></div>
                        <div style="display:flex;align-items:baseline;gap:8px;margin-bottom:20px;padding-bottom:20px;border-bottom:0.5px solid #2e2b23">
                          <span style="font-size:24px;font-weight:600;color:#b8960c" x-text="selectedItem?.price"></span>
                          <span x-show="selectedItem?.oldPrice" style="font-size:15px;color:#3a3530;text-decoration:line-through" x-text="selectedItem?.oldPrice"></span>
                        </div>
                        <!-- Addons placeholder -->
                        <div style="background:#131210;border:0.5px solid #2e2b23;border-radius:12px;padding:14px;margin-bottom:16px">
                          <div style="font-size:11px;letter-spacing:0.12em;color:#b8960c;margin-bottom:12px">SIZE</div>
                          <template x-for="opt in (selectedItem?.sizes || [])" :key="opt.id">
                            <div @click="selectedSize = opt.id"
                                 style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-radius:8px;margin-bottom:6px;cursor:pointer;border:0.5px solid #2e2b23;transition:all 0.15s"
                                 :style="selectedSize===opt.id ? 'border-color:#b8960c;background:#1a1810' : 'background:#0f0e0c'">
                              <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:18px;height:18px;border-radius:50%;border:1.5px solid;display:flex;align-items:center;justify-content:center"
                                     :style="selectedSize===opt.id ? 'border-color:#b8960c;background:#b8960c' : 'border-color:#3a3520'">
                                  <div x-show="selectedSize===opt.id" style="width:7px;height:7px;border-radius:50%;background:#0f0e0c"></div>
                                </div>
                                <span style="font-size:13px;color:#e8e0cc" x-text="opt.label"></span>
                              </div>
                              <span style="font-size:12px;color:#b8960c" x-text="opt.price === 0 ? 'Included' : '+$'+opt.price"></span>
                            </div>
                          </template>
                        </div>
                        <!-- Special instructions -->
                        <div style="margin-bottom:16px">
                          <div style="font-size:11px;letter-spacing:0.12em;color:#b8960c;margin-bottom:8px">SPECIAL INSTRUCTIONS</div>
                          <textarea style="width:100%;background:#131210;border:0.5px solid #2e2b23;border-radius:8px;padding:10px 12px;font-size:13px;color:#e8e0cc;resize:none;font-family:Inter,sans-serif;outline:none"
                                    rows="2" placeholder="Allergies, preferences..."></textarea>
                        </div>
                      </div>
                      <!-- Modal footer -->
                      <div style="padding:16px 20px;border-top:0.5px solid #2e2b23;background:#161614;display:flex;align-items:center;gap:12px">
                        <div style="display:flex;align-items:center;gap:10px;background:#131210;border-radius:99px;padding:6px 14px;border:0.5px solid #2e2b23">
                          <button @click="if(modalQty>1)modalQty--" style="width:24px;height:24px;border-radius:50%;border:0.5px solid #3a3520;background:#2a2720;color:#e8e0cc;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center">−</button>
                          <span style="font-size:16px;font-weight:500;color:#e8e0cc;min-width:20px;text-align:center" x-text="modalQty"></span>
                          <button @click="modalQty++" style="width:24px;height:24px;border-radius:50%;border:0.5px solid #b8960c;background:#b8960c;color:#0f0e0c;font-size:15px;cursor:pointer;display:flex;align-items:center;justify-content:center">+</button>
                        </div>
                        <button @click="addModalItem()"
                                style="flex:1;padding:13px;background:#b8960c;color:#0f0e0c;border:none;border-radius:12px;font-size:14px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:space-between">
                          <span>Add to order</span>
                          <span x-text="selectedItem ? '$'+(selectedItem.rawPrice * modalQty).toFixed(2) : ''"></span>
                        </button>
                      </div>
                    </div>
                  </div>

                </div><!-- end menuApp -->
              </div>
            </div>
          </div>
        </div>

      </div><!-- end x-data device -->
    </div><!-- end max-w -->
  </section>

  <!-- CTA under demo -->
  <section class="py-20" style="background:#0d0d0d">
    <div class="max-w-3xl mx-auto px-5 text-center">
      <h2 class="text-white font-bold text-3xl lg:text-4xl mb-4">Want this for your restaurant?</h2>
      <p style="color:#706860;font-size:16px;margin-bottom:32px;line-height:1.7">
        Create your free digital menu in under 10 minutes. No technical skills needed.
      </p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="/register" class="btn-orange glow-or px-8 py-4 rounded-xl text-base text-center">
          Create my free menu →
        </a>
        <a href="/pricing" class="btn-ghost-dark px-8 py-4 rounded-xl text-base text-center"
           style="border:0.5px solid #2a2a2a">
          View pricing
        </a>
      </div>
    </div>
  </section>

</div>
@endsection

@section('scripts')
<script>
function menuApp() {
  return {
    activeCategory: 0,
    selectedItem: null,
    selectedSize: null,
    modalQty: 1,
    cart: {},

    categories: [
      { name: 'Starters' },
      { name: 'Signatures' },
      { name: 'Desserts' },
      { name: 'Drinks' },
    ],

    items: [
      // STARTERS
      { id:1, cat:0, emoji:'🥗', name:'Wagyu Tartare', desc:'A5 wagyu, truffle emulsion, cured egg yolk, shallot crisp, Dijon', price:'$38', rawPrice:38, oldPrice:null, bg:'#1a100a', badge:'Chef\'s choice', featured:true,
        sizes:[{id:'classic',label:'Classic',price:0},{id:'large',label:'Large portion',price:8}] },
      { id:2, cat:0, emoji:'🧀', name:'Burrata Royale', desc:'Imported burrata, heritage tomatoes, 25yr aged balsamic, basil oil', price:'$22', rawPrice:22, oldPrice:'$28', bg:'#0e0e0a', badge:null, featured:true,
        sizes:[{id:'s',label:'Single',price:0},{id:'d',label:'Double',price:10}] },
      { id:3, cat:0, emoji:'🦞', name:'Lobster Bisque', desc:'Canadian lobster, cognac cream, Moroccan saffron, chive oil', price:'$32', rawPrice:32, oldPrice:null, bg:'#12080a', badge:null, featured:false,
        sizes:[{id:'cup',label:'Cup 280ml',price:0},{id:'bowl',label:'Bowl 480ml',price:8}] },
      { id:4, cat:0, emoji:'🥬', name:'Foie Gras Toast', desc:'Pan-seared foie gras, brioche, fig compote, fleur de sel', price:'$42', rawPrice:42, oldPrice:null, bg:'#1a0e0a', badge:'New', featured:false,
        sizes:[{id:'s',label:'Single slice',price:0},{id:'d',label:'Double',price:18}] },
      // SIGNATURES
      { id:5, cat:1, emoji:'🍖', name:'Duck Confit', desc:'48hr confit duck leg, cherry & port jus, foie gras torchon, pomme purée', price:'$58', rawPrice:58, oldPrice:null, bg:'#12080a', badge:'Signature', featured:true,
        sizes:[{id:'h',label:'Half portion',price:0},{id:'f',label:'Full portion',price:14}] },
      { id:6, cat:1, emoji:'🐟', name:'Sea Bass en Croûte', desc:'Wild sea bass in herb pastry, beurre blanc, capers, preserved lemon', price:'$52', rawPrice:52, oldPrice:null, bg:'#080e12', badge:null, featured:false,
        sizes:[{id:'s',label:'Standard',price:0}] },
      { id:7, cat:1, emoji:'🥩', name:'Wagyu Striploin', desc:'Japanese A5 striploin, bone marrow butter, truffle jus, pomme dauphine', price:'$95', rawPrice:95, oldPrice:null, bg:'#1a0a0a', badge:'Premium', featured:false,
        sizes:[{id:'200',label:'200g',price:0},{id:'300',label:'300g',price:28}] },
      // DESSERTS
      { id:8, cat:2, emoji:'🍫', name:'Choco Lava', desc:'Warm dark chocolate lava cake, Tahiti vanilla ice cream, gold leaf', price:'$18', rawPrice:18, oldPrice:null, bg:'#120808', badge:'New', featured:false,
        sizes:[{id:'s',label:'Single',price:0}] },
      { id:9, cat:2, emoji:'🍋', name:'Lemon Soufflé', desc:'Light Meyer lemon soufflé, limoncello crème, candied zest', price:'$16', rawPrice:16, oldPrice:null, bg:'#12120a', badge:null, featured:false,
        sizes:[{id:'s',label:'Standard',price:0}] },
      // DRINKS
      { id:10, cat:3, emoji:'🍾', name:'Krug Grande Cuvée', desc:'Prestige champagne, biscuity notes, exceptional complexity', price:'$180', rawPrice:180, oldPrice:null, bg:'#0a0e0a', badge:'Cellar pick', featured:false,
        sizes:[{id:'g',label:'Glass',price:0},{id:'b',label:'Bottle',price:620}] },
      { id:11, cat:3, emoji:'🍸', name:'Rose Water Spritz', desc:'Rosewater, elderflower, sparkling mineral, dried rose petals', price:'$14', rawPrice:14, oldPrice:null, bg:'#120a0e', badge:null, featured:false,
        sizes:[{id:'s',label:'Single',price:0}] },
    ],

    get currentItems() {
      return this.items.filter(i => i.cat === this.activeCategory);
    },
    get featuredItems() {
      return this.items.filter(i => i.featured);
    },
    get cartCount() {
      return Object.values(this.cart).reduce((s,i) => s + i.qty, 0);
    },
    get cartTotal() {
      return Object.values(this.cart).reduce((s,i) => s + i.price * i.qty, 0);
    },

    cartQty(id) { return this.cart[id]?.qty || 0; },

    addToCart(item) {
      if (this.cart[item.id]) {
        this.cart[item.id].qty++;
      } else {
        this.cart[item.id] = { name: item.name, price: item.rawPrice, qty: 1 };
      }
      this.cart = { ...this.cart };
    },
    removeFromCart(id) {
      if (!this.cart[id]) return;
      this.cart[id].qty--;
      if (this.cart[id].qty <= 0) delete this.cart[id];
      this.cart = { ...this.cart };
    },

    openModal(item) {
      this.selectedItem = item;
      this.selectedSize = item.sizes?.[0]?.id || null;
      this.modalQty = 1;
    },
    addModalItem() {
      if (!this.selectedItem) return;
      const sizeExtra = this.selectedItem.sizes?.find(s => s.id === this.selectedSize)?.price || 0;
      const total = (this.selectedItem.rawPrice + sizeExtra) * this.modalQty;
      if (this.cart[this.selectedItem.id]) {
        this.cart[this.selectedItem.id].qty += this.modalQty;
      } else {
        this.cart[this.selectedItem.id] = { name: this.selectedItem.name, price: total / this.modalQty, qty: this.modalQty };
      }
      this.cart = { ...this.cart };
      this.selectedItem = null;
    },

    orderWhatsApp() {
      const lines = Object.values(this.cart)
        .map(i => `• ${i.qty}x ${i.name} — $${(i.price * i.qty).toFixed(2)}`).join('\n');
      const total = this.cartTotal.toFixed(2);
      const msg = `Hello! I'd like to place an order:\n\n🍽️ *Maison Dorée*\n📍 Table 4\n\n*My Order:*\n${lines}\n\n💰 *Total: $${total}*\n\nThank you!`;
      window.open(`https://wa.me/96170012451?text=${encodeURIComponent(msg)}`, '_blank');
    },
    openWhatsApp() {
      window.open('https://wa.me/96170012451', '_blank');
    },
  };
}
</script>
@endsection
