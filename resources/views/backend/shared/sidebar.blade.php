<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto">
                <a class="navbar-brand" href="{{route('dashboard')}}">
                    <span class="brand-logo">
                        <img src="{{setting('dashboard_logo', '')}}" alt="">
                    </span>
                    <h2 class="brand-text">{{setting('website_name', config('app.name'))}}</h2>
                </a>
            </li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse"><i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc" data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content" style="overflow: auto">
        <ul class="navigation navigation-main"  id="main-menu-navigation" data-menu="menu-navigation">

            <li class="nav-item {{route_is('dashboard', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('dashboard')}}">
                    <i data-feather='home'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.dashboard')}}</span>
                </a>
            </li>


            @ableTo(read_brand, create_brand)
            <li class=" nav-item has-sub {{route_is('brand.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='star'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.brand')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_brand)
                    <li class="{{route_is('brand.index', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('brand.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_brands')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(create_brand)
                    <li class="{{route_is('brand.create', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('brand.create')}}">
                            <i data-feather='plus-square'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.add_new_brand')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo

            @ableTo(read_category, create_category)
            <li class=" nav-item has-sub {{route_is('category.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='grid'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.category')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_category)
                    <li class="{{route_is('category.index', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('category.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_categories')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(create_category)
                    <li class="{{route_is('category.create', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('category.create')}}">
                            <i data-feather='plus-square'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.add_new_category')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo

            @ableTo(read_tag, create_tag)
            <li class=" nav-item has-sub {{route_is('tag.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='tag'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.tag')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_tag)
                    <li class="{{route_is('tag.index', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('tag.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_tags')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(create_tag)
                    <li class="{{route_is('tag.create', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('tag.create')}}">
                            <i data-feather='plus-square'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.add_new_tag')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo
            @ableTo(read_attribute, read_attribute-options)
            <li class=" nav-item has-sub {{route_is('attributes.*', 'open', route_is('attribute-options.*', 'open'))}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='layers'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.product_setup')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_attribute)
                    <li class="{{route_is('attributes.*', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('attributes.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_attributes')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(read_attribute-options)
                    <li class="{{route_is('attribute-options.*', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('attribute-options.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_attribute_options')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo

            @ableTo(read_product, create_product)
            <li class=" nav-item has-sub {{route_is('products.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='package'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.product')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_product)
                    <li class="{{route_is('products.index', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('products.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_products')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(create_product)
                    <li class="{{route_is('product-setup.create', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('product-setup.create')}}">
                            <i data-feather='plus-square'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.add_new_product')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo

            @ableTo(read_coupon)
            <li class="nav-item {{route_is('coupons.*', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('coupons.index')}}">
                    <i data-feather='zap-off'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_coupons')}}</span>
                </a>
            </li>
            @endAbleTo
            

            @if(auth()->user()->isMarketer)
                @ableTo(read_commission)
                <li class="nav-item {{route_is('commissions.index', 'active')}}">
                    <a class="d-flex align-items-center" href="{{route('commissions.index')}}">
                        <i data-feather='shopping-cart'></i>
                        <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_commissions')}}</span>
                    </a>
                </li>
                @endAbleTo
            @endif


            @ableTo(read_review)
            <li class="nav-item {{route_is('reviews.index', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('reviews.index')}}">
                    <i data-feather='list'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_reviews')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_vendor)
            <li class="nav-item {{route_is('vendors.index', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('vendors.index')}}">
                    <i data-feather='box'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_vendors')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_user)
            <li class="nav-item {{route_is('users.index', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('users.index')}}">
                    <i data-feather='users'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_clients')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_tax)
            <li class="nav-item {{route_is('tax.index', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('tax.index')}}">
                    <i data-feather='dollar-sign'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_taxs')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_message)
            <li class="nav-item {{route_is('messages.index', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('messages.index')}}">
                    <i data-feather='message-square'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_messages')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_order)
            <li class="nav-item {{route_is('orders.index', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('orders.index')}}">
                    <i data-feather='shopping-cart'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_orders')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_flash-sale)
            <li class="nav-item {{route_is('flash-sale.*', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('flash-sale.index')}}">
                    <i data-feather='zap'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_flash-sales')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_cart)
            <li class="nav-item {{route_is('carts.*', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('carts.index')}}">
{{--                    <i data-feather='shopping-bag'></i>--}}
                    <i data-feather='clipboard'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_invoices')}}</span>
                </a>
            </li>
            @endAbleTo

            @ableTo(read_promotion)
            <li class="nav-item {{route_is('promotions.*', 'active')}}">
                <a class="d-flex align-items-center" href="{{route('promotions.index')}}">
                    <i data-feather='gift'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_promotions')}}</span>
                </a>
            </li>
            @endAbleTo
            <li class=" nav-item has-sub {{route_is('products.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='dollar-sign'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_payouts')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_payout)
                    <li class="nav-item {{route_is('payouts.*', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('payouts.index')}}">
                            <i data-feather='dollar-sign'></i>
                            <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_payouts')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(read_marketer)
                    <li class="nav-item {{route_is('marketers.*', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('marketers.index')}}">
                            <i data-feather='instagram'></i>
                            <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.show_all_marketers')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            



            @ableTo(read_admin, create_admin)
            <li class=" nav-item has-sub {{route_is('admin.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='users'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.admin')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_admin)
                    <li class="{{route_is('admin.index', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('admin.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_admins')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(create_admin)
                    <li class="{{route_is('admin.create', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('admin.create')}}">
                            <i data-feather='user-plus'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.add_new_admin')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo
            @ableTo(read_role, create_role)
            <li class="nav-item has-sub {{route_is('role.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='shield'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.roles')}}</span>
                </a>

                <ul class="menu-content">
                    @ableTo(read_role)
                    <li class="{{route_is('role.index', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('role.index')}}">
                            <i data-feather='list'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.show_all_roles')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(create_role)
                    <li class="{{route_is('role.create', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('role.create')}}">
                            <i data-feather='plus-square'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.add_new_role')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo

            @ableTo(full_management_translation, full_management_country, full_management_language, full_management_currency, full_management_backup, full_management_general, full_management_menus, full_management_slider)
            <li class=" nav-item has-sub {{route_is('setting.*', 'open')}}">
                <a class="d-flex align-items-center" href="javascript:void(0)">
                    <i data-feather='settings'></i>
                    <span class="menu-title text-truncate" data-i18n="Card">{{__('backend.sidebar.settings')}}</span>
                </a>

                <ul class="menu-content">

                    @ableTo(full_management_slider)
                    <li class="{{route_is('setting.slider', 'active')}}">
                        <a class="d-flex align-items-center" href="{{__(route('setting.slider'))}}">
                            <i data-feather='book'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.slider')}}</span>
                        </a>
                    </li>
                    @endAbleTo

                    @ableTo(full_management_translation)
                    <li class="{{route_is('setting.translation', 'active')}}">
                        <a class="d-flex align-items-center" href="{{__(route('setting.translation'))}}">
                            <i data-feather='book'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.translation')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(full_management_country)
                    <li class="{{route_is('setting.country', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('setting.country')}}">
                            <i data-feather='flag'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.country')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(full_management_language)
                    <li class="{{route_is('setting.language', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('setting.language')}}">
                            <i data-feather='globe'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.language')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(full_management_currency)
                    <li class="{{route_is('setting.currency', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('setting.currency')}}">
                            <i data-feather='dollar-sign'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.currency')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(full_management_backup)
                    <li class="{{route_is('setting.backup', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('setting.backup')}}">
                            <i data-feather='hard-drive'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.backup')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(full_management_general)
                    <li class="{{route_is('setting.general', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('setting.general')}}">
                            <i data-feather='mail'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.general')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                    @ableTo(full_management_menus)
                    <li class="{{route_is('setting.menus', 'active')}}">
                        <a class="d-flex align-items-center" href="{{route('setting.menus')}}">
                            <i data-feather='layout'></i>
                            <span class="menu-item text-truncate" data-i18n="Basic">{{__('backend.sidebar.menus')}}</span>
                        </a>
                    </li>
                    @endAbleTo
                </ul>
            </li>
            @endAbleTo

        </ul>
    </div>
</div>
<!-- END: Main Menu-->
