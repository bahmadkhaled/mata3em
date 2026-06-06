import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/models/analytics_summary.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/currency_formatter.dart';
import '../order/whatsapp_order.dart';
import 'cart_provider.dart';

class CartFab extends ConsumerWidget {
  const CartFab({
    super.key,
    required this.token,
    required this.menu,
  });

  final String token;
  final PublicMenu menu;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final cart = ref.watch(cartNotifierProvider);
    final count = cart.fold(0, (sum, l) => sum + l.quantity);
    if (count == 0) return const SizedBox.shrink();

    return FloatingActionButton(
      onPressed: () => showModalBottomSheet(
        context: context,
        isScrollControlled: true,
        builder: (_) => CartSheet(token: token, menu: menu),
      ),
      child: Badge(
        label: Text('$count'),
        child: const Icon(Icons.shopping_cart),
      ),
    );
  }
}

class CartSheet extends ConsumerWidget {
  const CartSheet({
    super.key,
    required this.token,
    required this.menu,
  });

  final String token;
  final PublicMenu menu;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final lines = ref.watch(cartNotifierProvider);
    final total = lines.fold(0.0, (sum, l) => sum + l.lineTotal);

    return DraggableScrollableSheet(
      initialChildSize: 0.6,
      maxChildSize: 0.95,
      minChildSize: 0.4,
      expand: false,
      builder: (context, scrollController) => Column(
        children: [
          const SizedBox(height: 8),
          Container(
            width: 40,
            height: 4,
            decoration: BoxDecoration(
              color: Colors.grey.shade300,
              borderRadius: BorderRadius.circular(2),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Your order',
                  style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                ),
                Text('${lines.length} items'),
              ],
            ),
          ),
          Expanded(
            child: ListView.builder(
              controller: scrollController,
              itemCount: lines.length,
              itemBuilder: (context, i) {
                final line = lines[i];
                return Dismissible(
                  key: ValueKey(line.item.id),
                  direction: DismissDirection.endToStart,
                  onDismissed: (_) => ref
                      .read(cartNotifierProvider.notifier)
                      .removeItem(line.item.id),
                  background: Container(
                    color: AppColors.error,
                    alignment: Alignment.centerRight,
                    padding: const EdgeInsets.only(right: 16),
                    child: const Icon(Icons.delete, color: Colors.white),
                  ),
                  child: ListTile(
                    title: Text(line.item.name),
                    subtitle: Text(
                      CurrencyFormatter.format(
                        line.item.price,
                        currencyCode: menu.currency,
                      ),
                    ),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.remove_circle_outline),
                          onPressed: () => ref
                              .read(cartNotifierProvider.notifier)
                              .removeItem(line.item.id),
                        ),
                        Text('${line.quantity}'),
                        IconButton(
                          icon: const Icon(Icons.add_circle_outline),
                          onPressed: () => ref
                              .read(cartNotifierProvider.notifier)
                              .addItem(line.item),
                        ),
                        Text(
                          CurrencyFormatter.format(
                            line.lineTotal,
                            currencyCode: menu.currency,
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
          ),
          const Divider(),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                const Text('Subtotal: '),
                Text(
                  CurrencyFormatter.format(
                    total,
                    currencyCode: menu.currency,
                  ),
                  style: const TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 18,
                  ),
                ),
              ],
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF25D366),
                ),
                onPressed: lines.isEmpty
                    ? null
                    : () => WhatsAppOrder.place(
                          ref: ref,
                          token: token,
                          menu: menu,
                          lines: lines,
                        ),
                icon: const Icon(Icons.chat),
                label: const Text('Order via WhatsApp'),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
