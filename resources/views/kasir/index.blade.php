@extends('template.master')
@section('content')
    <style>
        .card-input-element {
            display: none;
        }

        .card-input {
            margin: 10px;
            padding: 0px;
        }

        .card-input:hover {
            cursor: pointer;
        }

        .card-input-element:checked+.card-input {
            box-shadow: 0 0 1px 1px #2ecc71;
        }

        div.scrollmenu {
            /* background-color: #333; */
            overflow: auto;
            white-space: nowrap;
        }

        div.scrollmenu a {
            display: inline-block;
            text-decoration: none;
        }

        div.scrollmenu a:hover {
            background-color: #777;
        }
    </style>
    <div id="main-content">
        <div class="container-fluid">
            <div class="block-header">
                <div class="row">
                    <div class="col-12">
                        <h2 class="float-left">Kasir</h2>
                        {{-- <button type="button" class="btn btn-sm btn-primary float-right" data-toggle="modal"
                            data-target="#add-varian">
                            <i class="fa fa-plus-circle"></i>
                            Tambah Varian
                        </button> --}}
                        {{-- <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="fa fa-dashboard"></i></a>
                            </li>
                            <li class="breadcrumb-item">Dashboard</li>
                            <li class="breadcrumb-item active">Analytical</li>
                        </ul> --}}
                    </div>
                    {{-- <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="d-flex flex-row-reverse">
                            <div class="page_action">
                                <button type="button" class="btn btn-primary"><i class="fa fa-download"></i>
                                    Download report</button>
                                <button type="button" class="btn btn-secondary"><i class="fa fa-send"></i> Send
                                    report</button>
                            </div>
                            <div class="p-2 d-flex">

                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="scrollmenu">
                        <a href="javascript:void(0)" kategori_id="all" id="kategori"
                            class="btn btn-xs ml-2 boxselect btn-primary">All</a>
                        @foreach ($kategori as $k)
                            <a href="javascript:void(0)" kategori_id="{{ $k->id }}" id="kategori"
                                class="btn btn-xs ml-3 boxselect btn-primary">{{ $k->kategori }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="col-6">
                    <input type="text" id="search_field" class=" form-control" placeholder="Cari Produk...">
                </div>
            </div>

            <div class="row justify-content-center clearfix row-deck mt-4" id="demonames">


                @foreach ($produk as $d)
                    <div class="col-lg-3 col-md-6 col-sm-12 box all {{ $d->kategori_id }}">
                        <a href="#modal_detail_produk{{ $d->id }}" data-toggle="modal">
                            <div class="card">
                                {{-- <div class="card-header text-center">
                                    
                                </div> --}}
                                <div class="card-body text-center">
                                    <img src="http://127.0.0.1:8000/{{ $d->foto }}" class="lazy" width="100px;"
                                        loading="lazy" />

                                    <h6 class="text-info mt-2 demoname">{{ $d->nm_produk }}</h6>
                                    <ul class="social-links list-unstyled">
                                        <li><a title="facebook"href="javascript:void(0);"><i
                                                    class="zmdi zmdi-facebook"></i></a>
                                        </li>
                                        <li><a title="twitter"href="javascript:void(0);"><i
                                                    class="zmdi zmdi-twitter"></i></a>
                                        </li>
                                        <li><a title="instagram"href="javascript:void(0);"><i
                                                    class="zmdi zmdi-instagram"></i></a>
                                        </li>
                                    </ul>
                                    {{-- <small>795 Folsom Ave, Suite 600 San Francisco,<br> CADGE 94107</small> --}}
                                    <h6>Rp. {{ number_format($d->harga) }}</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>

        </div>
    </div>

    <!-- Modal -->

    @foreach ($produk as $d)
        <form class="input_cart">
            <div class="modal fade modal-cart" id="modal_detail_produk{{ $d->id }}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">{{ $d->nm_produk }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body row">

                            <input type="hidden" name="id_produk" value="{{ $d->id }}">
                            <input type="hidden" name="tampil_varian" value="{{ $d->tampil_varian }}">
                            <input type="hidden" name="id_harga" value="{{ $d->id_harga }}">
                            <input type="hidden" name="nm_produk" value="{{ $d->nm_produk }}">
                            <input type="hidden" name="foto" value="{{ $d->foto }}">

                            <div class="col-4">
                                <img src="http://127.0.0.1:8000/{{ $d->foto }}" class="lazy" width="130px;"
                                    loading="lazy" />
                            </div>
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-12">
                                        <p>
                                            @if ($d->resep)
                                                Resep :
                                                @foreach ($d->resep as $r)
                                                    ({{ $r->takaran }} {{ $r->bahan->bahan }})
                                                    ,
                                                @endforeach
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="">Jumlah</label>
                                            <input type="number" class="form-control" name="qty" value="1"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="">Harga</label>
                                            <input type="number" class="form-control" name="harga"
                                                value="{{ $d->harga }}" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="">Catatan (Optional)</label>
                                            <input type="text" class="form-control" name="catatan">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-12">
                                        <h6>Pilih Saos</h6>
                                    </div>

                                    @foreach ($varian as $v)
                                        <div class="col-4">
                                            <label>
                                                <input type="radio" name="varian_id[]"
                                                    value="{{ $v->id }}|{{ $v->nm_varian }}"
                                                    class="card-input-element" />
                                                <div class="card card-default card-input">
                                                    <div class="card-header">{{ $v->nm_varian }}</div>
                                                    {{-- <div class="card-body">
                                                Product specific content
                                            </div> --}}
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach

                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Masuk Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endforeach

    <div class="modal fade" id="modal_cart" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Keranjang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="cart">



                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>




@section('script')
    <script type="text/javascript" src="{{ asset('cart') }}/jquery.lazy.min.js"></script>
    <script type="text/javascript" src="{{ asset('cart') }}/jquery.lazy.plugins.min.js"></script>
    <script src="{{ asset('cart') }}/ecom-utils.polyfill.min.js"></script>
    <script src="{{ asset('cart') }}/eventemitter3.umd.min.js"></script>
    <script src="{{ asset('cart') }}/ecom-cart.var.min.js"></script>

    <script>
        $(document).ready(function() {

            function numberWithCommas(x) {
                return x.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
            }

            $(function() {
                $('.lazy').Lazy();
            });

            //search
            $('.boxselect').click(function() {
                $this = $(this);
                $('.box').hide();
                $('.' + $this.attr('kategori_id')).show();
                console.log("showing " + $this.attr('kategori_id') + " boxes");
            });


            var btsearch = {
                init: function(search_field, searchable_elements, searchable_text_class) {
                    $(search_field).keyup(function(e) {
                        e.preventDefault();
                        var query = $(this).val().toLowerCase();
                        if (query) {
                            // loop through all elements to find match
                            $.each($(searchable_elements), function() {
                                var title = $(this).find(searchable_text_class).text()
                                    .toLowerCase();
                                if (title.indexOf(query) == -1) {
                                    $(this).hide();
                                } else {
                                    $(this).show();
                                }
                            });
                        } else {
                            // empty query so show everything
                            $(searchable_elements).show();
                        }
                    });
                }
            }

            // INIT
            $(function() {

                btsearch.init('#search_field', '#demonames div', '.demoname');
            });
            //end search

            <?php if(session('success')): ?>
            // notification popup
            toastr.options.closeButton = true;
            toastr.options.positionClass = 'toast-top-right';
            toastr.options.showDuration = 1000;
            toastr['success']('<?= session('success') ?>');
            <?php endif; ?>

            <?php if(session('error')): ?>
            // notification popup
            toastr.options.closeButton = true;
            toastr.options.positionClass = 'toast-top-right';
            toastr.options.showDuration = 1000;
            toastr['error']('<?= session('error') ?>');
            <?php endif; ?>


            function loadCart() {

                let cart = '';
                if (ecomCart.data.items === undefined || ecomCart.data.items.length === 0) {

                    cart +=
                        '<center><br><br><img width="100" src="{{ asset('cart') }}/empty-cart.png" alt=""><br><br><h5>Keranjang belanja kosong!</h5></center><br>';
                } else {
                    let totl = 0;
                    let jml_produk = 0;
                    jQuery.each(ecomCart.data.items, (index, item) => {
                        let subtotal = 0;
                        let varian = '';

                        if (item.varian !== undefined || item.varian.length !== 0 || item.varian != '') {
                            jQuery.each(item.varian, (i, v) => {
                                let harga_v = v['harga'] != 0 ? (parseInt(v['harga']) * item[
                                    'quantity']) : '';
                                varian +=
                                    '<div class="font-weight-medium d-none d-sm-block">' +
                                    v['nm_varian'] + ' ' + harga_v + '</div>';

                                subtotal += (parseInt(v['harga']) * item['quantity']);
                                totl += (parseInt(v['harga']) * item['quantity']);
                            });

                        }

                        subtotal += (parseInt(item['price']) * item['quantity']);
                        totl += (parseInt(item['price']) * item['quantity']);
                        jml_produk += item['quantity'];

                        cart +=
                            '<div class="d-flex flex-row mb-3"><img src="http://127.0.0.1:8000/' +
                            item['foto'] +
                            '" class="list-thumbnail border-0" width="130px;" /><div class="pl-3"><p class="list-item-heading">' +
                            item['name'] +
                            '</p><div class="font-weight-medium d-none d-sm-block">' + item[
                                'quantity'] + ' x ' + numberWithCommas(parseInt(item['price'])) +
                            '</div> ' + varian +
                            ' <div class="font-weight-medium d-none d-sm-block">' + item[
                                'catatan'] +
                            '</div> <div class="font-weight-medium d-none d-sm-block"><b>Subtotal : ' +
                            numberWithCommas(subtotal) +
                            '</b></div><div class="pr-4 d-none d-sm-block mt-3"><div class="row"><div class="col-sm-4 col-md-4"><a class="min_cart mr-2" rowId="' +
                            item['_id'] + '" qty="' + item['quantity'] +
                            '" href="javascript:void(0)" style="margin-top: 50px;"><i class="fa fa-minus"></i></a></div><div class="col-sm-4 col-md-4"><a class="delete_cart mr-2" rowId="' +
                            item['_id'] +
                            '" href="javascript:void(0)" style="margin-top: 50px;"><i class="fa fa-times"></i></a></div><div class="col-sm-4 col-md-4"><a class="plus_cart mr-2" rowId="' +
                            item['_id'] + '" qty="' + item['quantity'] +
                            '"  href="javascript:void(0)" style="margin-top: 50px;"><i class="fa fa-plus"></i></a></div></div></div></div></div><hr style="background-color: white;">';
                    });

                    cart +=
                        '<div class="row"><div class="col-12"><label for="">Jenis Order</label><select name="delivery_id" class="form-control">@foreach ($delivery as $dr)<option value="{{ $dr->id }}">{{ $dr->delivery }}</option>@endforeach</select></div><div class="col-12"><label for="">Jenis Pembayaran</label><select name="pembayaran_id" class="form-control">@foreach ($pembayaran as $pm)<option value="{{ $pm->id }}">{{ $pm->pembayaran }}</option>@endforeach</select></div><div class="col-12"><hr></div></div><div class="row"> @foreach ($karyawan as $k) <div class="col-4"><label><input type="checkbox" name="karyawan_id[]" value="{{ $k->id }}" class="card-input-element"/><div class="card card-default card-input"><div class="card-header">{{ $k->nama }}</div></div></label></div>@endforeach</div>';

                    cart += '<div class="container"><strong>Total ' + jml_produk +
                        ' produk</strong> <strong style="float: right;">Rp. ' + numberWithCommas(totl) +
                        '</strong></div>';
                }

                $('#cart').html(cart);
            }

            loadCart();


            $(document).on('submit', '.input_cart', async function(event) {
                event.preventDefault();

                const dataD = $(this).serializeArray();

                //  console.log(dataD);


                let id_produk = '';
                let harga = '';
                let nm_produk = '';
                let catatan = '';
                let foto = '';
                let qty = '';

                let varian = [];

                let varian_c = '';

                $.each(dataD, function(index, d) {

                    if (d.name == 'id_produk') {
                        id_produk = d.value;
                        // console.log(id_produk);
                    }

                    if (d.name == 'harga') {
                        harga = d.value;
                    }

                    if (d.name == 'qty') {
                        qty = d.value;
                    }

                    if (d.name == 'nm_produk') {
                        nm_produk = d.value;
                    }

                    if (d.name == 'catatan') {
                        catatan = d.value;
                    }

                    if (d.name == 'foto') {
                        foto = d.value;
                    }

                    if (d.name == 'varian_id[]') {
                        const dat = d.value.split('|')
                        varian.push({
                            id: dat[0],
                            nm_varian: dat[1],
                            harga: 0,
                        });

                        varian_c += dat[1];

                    }


                });

                if (varian.length === 0) {
                    toastr.options.closeButton = true;
                    toastr.options.positionClass = 'toast-top-right';
                    toastr.options.showDuration = 1000;
                    toastr['error']('Pilih Saos terlebih dahulu!');
                } else {
                    let _id = id_produk + catatan + nm_produk + varian_c;
                    let product_id = id_produk + catatan + nm_produk + varian_c;
                    let sku = nm_produk.split(" ").join("");

                    await ecomCart.addItem({
                        _id: _id,
                        product_id: product_id,
                        sku: sku,
                        name: nm_produk,
                        quantity: parseInt(qty),
                        price: parseInt(harga),
                        keep_item_price: false,
                        foto: foto,
                        catatan: catatan,
                        id_bujur: id_produk,
                        varian: varian,
                        diskon: 0,
                        harga_normal: parseInt(harga),
                        dp: 0,
                    });

                    console.log(ecomCart.data.items);

                    loadCart();

                    $('.modal-cart').modal('hide');
                }



            });

            $(document).on('click', '.delete_cart', function(event) {
                var rowId = $(this).attr("rowId");

                ecomCart.removeItem(rowId);

                loadCart();

            });

            $(document).on('click', '.min_cart', function() {
                const rowId = $(this).attr("rowId");
                const qty = $(this).attr("qty");

                ecomCart.increaseItemQnt(rowId, -1);
                loadCart();

            });

            $(document).on('click', '.plus_cart', function() {
                const rowId = $(this).attr("rowId");
                const qty = $(this).attr("qty");

                ecomCart.increaseItemQnt(rowId, 1);
                loadCart();

            });


        });
    </script>
@endsection
@endsection
