<section class="main-menu">
    <div class="conmymenu">
        <div class="row-menu">
            <div class="nav-menu">
                <nav class="main-menu-bar">
                    <ul class="menu-list">

                        {{-- 1. DANH MỤC SẢN PHẨM TỪ DATABASE --}}
                        @if (isset($categories))
                            @foreach ($categories as $grandParent)
                                @if ($grandParent->is_featured == 0)
                                    @continue
                                @endif

                                {{-- Bỏ qua các slug không mong muốn --}}
                                @if (in_array($grandParent->slug, ['khuyen-mai', 'laptop-mong-nhe-cao-cap', 'hoc-tap-van-phong', 'laptop-do-hoa', 'laptop-gaming']))
                                    @continue
                                @endif

                                <li class="has-mega-menu">
                                    <a href="{{ route('client.category', $grandParent->slug) }}">
                                        {{-- THAY ĐỔI TẠI ĐÂY: Hiển thị ảnh thay cho Icon --}}
                                        @if($grandParent->image)
                                            <img src="{{ asset('storage/' . $grandParent->image) }}" 
                                                 alt="{{ $grandParent->name }}" 
                                                 class="menu-category-img">
                                        @else
                                            <i class="ri-layout-horizontal-line"></i>
                                        @endif
                                        <span>{{ $grandParent->name }}</span>
                                    </a>

                                    {{-- Mega Menu (Giữ nguyên logic cũ) --}}
                                    @if ($grandParent->childrenActive->count() > 0)
                                        <div class="mega-dropdown">
                                            <div class="mega-container">
                                                @foreach ($grandParent->childrenActive as $parent)
                                                    <div class="mega-col">
                                                        <h3 class="mega-title">
                                                            <a href="{{ route('client.category', $parent->slug) }}"
                                                                style="color: inherit; text-decoration: none; display: block; width: 100%; height: 100%;">
                                                                {{ $parent->name }}
                                                            </a>
                                                        </h3>
                                                        <ul>
                                                            @foreach ($parent->childrenActive as $child)
                                                                <li>
                                                                    <a href="{{ route('client.category', $child->slug) }}">
                                                                        {{ $child->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        @endif

                        {{-- Tin tức --}}
                        @if (isset($newsCategories))
                            @foreach ($newsCategories as $newsCat)
                                <li>
                                    <a href="{{ route('client.news.category', $newsCat->slug) }}">
                                        {{-- Bạn cũng có thể áp dụng tương tự cho News nếu có cột image --}}
                                        <i class="{{ $newsCat->icon ?? 'far fa-newspaper' }}"></i>
                                        <span>{{ $newsCat->ten_danh_muc }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>