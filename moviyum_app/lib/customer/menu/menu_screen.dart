import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/locale_helper.dart';
import '../../core/utils/whatsapp_helper.dart';
import '../../core/widgets/error_view.dart';
import '../../core/widgets/shimmer_box.dart';
import '../cart/cart_sheet.dart';
import 'menu_provider.dart';
import 'category_tabs.dart';
import 'item_card.dart';

class MenuScreen extends ConsumerStatefulWidget {
  const MenuScreen({super.key, required this.token});

  final String token;

  @override
  ConsumerState<MenuScreen> createState() => _MenuScreenState();
}

class _MenuScreenState extends ConsumerState<MenuScreen>
    with TickerProviderStateMixin {
  TabController? _tabController;
  final _scrollController = ScrollController();
  final _sectionKeys = <int, GlobalKey>{};

  @override
  void dispose() {
    _tabController?.dispose();
    _scrollController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final menuAsync = ref.watch(customerMenuProvider(widget.token));

    return menuAsync.when(
      loading: () => const _MenuSkeleton(),
      error: (e, _) => Scaffold(
        body: ErrorView(
          message: e.toString(),
          onRetry: () => ref.invalidate(customerMenuProvider(widget.token)),
        ),
      ),
      data: (menu) {
        _ensureTabs(menu.categories.length);
        final brandColor = _parseColor(menu.tenant.brandColor);
        final locale = menu.locale;

        return LocaleHelper.wrapRtl(
          locale: locale,
          child: Scaffold(
            floatingActionButton: CartFab(
              token: widget.token,
              menu: menu,
            ),
            body: NestedScrollView(
              controller: _scrollController,
              headerSliverBuilder: (context, innerBoxIsScrolled) => [
                SliverAppBar(
                  expandedHeight: 200,
                  pinned: true,
                  flexibleSpace: FlexibleSpaceBar(
                    title: innerBoxIsScrolled
                        ? Text(menu.tenant.name)
                        : null,
                    background: Container(
                      color: brandColor,
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          if (menu.tenant.logoUrl != null)
                            CircleAvatar(
                              radius: 36,
                              backgroundImage:
                                  CachedNetworkImageProvider(
                                menu.tenant.logoUrl!,
                              ),
                            ),
                          const SizedBox(height: 8),
                          Text(
                            menu.tenant.name,
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 22,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          Chip(
                            label: Text(
                              menu.branch.isOpenNow ? 'Open' : 'Closed',
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  actions: [
                    if (menu.branch.whatsapp != null)
                      IconButton(
                        icon: const Icon(Icons.chat),
                        onPressed: () async {
                          final phone = menu.branch.whatsapp!;
                          await WhatsAppHelper.openWhatsApp(
                            phone: phone,
                            message: 'Hello!',
                          );
                          await trackWhatsappClick(ref, widget.token);
                        },
                      ),
                  ],
                ),
                if (_tabController != null && menu.categories.isNotEmpty)
                  SliverPersistentHeader(
                    pinned: true,
                    delegate: _TabsDelegate(
                      child: CategoryTabs(
                        categories: menu.categories,
                        controller: _tabController!,
                        onTap: _scrollToCategory,
                      ),
                    ),
                  ),
              ],
              body: ListView.builder(
                padding: const EdgeInsets.all(12),
                itemCount: menu.categories.length,
                itemBuilder: (context, i) {
                  final cat = menu.categories[i];
                  _sectionKeys.putIfAbsent(cat.id, GlobalKey.new);
                  return Column(
                    key: _sectionKeys[cat.id],
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          Container(
                            width: 4,
                            height: 24,
                            color: brandColor,
                          ),
                          const SizedBox(width: 8),
                          Text(
                            cat.name,
                            style: const TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      GridView.builder(
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        gridDelegate:
                            const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2,
                          childAspectRatio: 0.72,
                          crossAxisSpacing: 8,
                          mainAxisSpacing: 8,
                        ),
                        itemCount: cat.items.length,
                        itemBuilder: (context, j) => ItemCard(
                          item: cat.items[j],
                          currency: menu.currency,
                        ),
                      ),
                      const SizedBox(height: 24),
                    ],
                  );
                },
              ),
            ),
          ),
        );
      },
    );
  }

  void _ensureTabs(int count) {
    if (_tabController != null && _tabController!.length == count) return;
    _tabController?.dispose();
    if (count == 0) return;
    _tabController = TabController(length: count, vsync: this);
  }

  void _scrollToCategory(int index) {
    final cat = ref
        .read(customerMenuProvider(widget.token))
        .value
        ?.categories[index];
    if (cat == null) return;
    final key = _sectionKeys[cat.id];
    final ctx = key?.currentContext;
    if (ctx != null) {
      Scrollable.ensureVisible(
        ctx,
        duration: const Duration(milliseconds: 300),
      );
    }
  }

  Color _parseColor(String? hex) {
    if (hex == null || hex.isEmpty) return AppColors.primary;
    try {
      final value = hex.replaceFirst('#', '');
      return Color(int.parse('FF$value', radix: 16));
    } catch (_) {
      return AppColors.primary;
    }
  }
}

class _TabsDelegate extends SliverPersistentHeaderDelegate {
  _TabsDelegate({required this.child});

  final Widget child;

  @override
  double get minExtent => 48;

  @override
  double get maxExtent => 48;

  @override
  Widget build(
    BuildContext context,
    double shrinkOffset,
    bool overlapsContent,
  ) =>
      child;

  @override
  bool shouldRebuild(covariant _TabsDelegate oldDelegate) => false;
}

class _MenuSkeleton extends StatelessWidget {
  const _MenuSkeleton();

  @override
  Widget build(BuildContext context) {
    return const Scaffold(
      body: Column(
        children: [
          ShimmerBox(width: double.infinity, height: 200, borderRadius: 0),
          SizedBox(height: 16),
          ShimmerBox(width: double.infinity, height: 40),
          SizedBox(height: 16),
          Expanded(
            child: Padding(
              padding: EdgeInsets.all(12),
              child: Row(
                children: [
                  Expanded(child: ShimmerBox(width: double.infinity, height: 200)),
                  SizedBox(width: 8),
                  Expanded(child: ShimmerBox(width: double.infinity, height: 200)),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
