import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:shimmer/shimmer.dart';

import '../../core/models/menu_item.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/currency_formatter.dart';
import '../cart/cart_provider.dart';

class ItemCard extends ConsumerWidget {
  const ItemCard({
    super.key,
    required this.item,
    this.currency = 'USD',
  });

  final MenuItem item;
  final String currency;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final cart = ref.watch(cartNotifierProvider);
    final qty = cart
        .where((l) => l.item.id == item.id)
        .fold(0, (sum, l) => sum + l.quantity);

    return Card(
      clipBehavior: Clip.antiAlias,
      child: Stack(
        children: [
          Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              SizedBox(
                height: 140,
                child: item.thumbUrl != null
                    ? CachedNetworkImage(
                        imageUrl: item.thumbUrl!,
                        fit: BoxFit.cover,
                        placeholder: (_, __) => Shimmer.fromColors(
                          baseColor: Colors.grey.shade300,
                          highlightColor: Colors.grey.shade100,
                          child: Container(color: Colors.white),
                        ),
                        errorWidget: (_, __, ___) => Container(
                          color: Colors.grey.shade200,
                          child: const Icon(Icons.restaurant, size: 40),
                        ),
                      )
                    : Container(
                        color: Colors.grey.shade200,
                        child: const Icon(Icons.restaurant, size: 40),
                      ),
              ),
              Padding(
                padding: const EdgeInsets.all(10),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      item.name,
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                    if (item.description != null) ...[
                      const SizedBox(height: 4),
                      Text(
                        item.description!,
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: TextStyle(
                          color: Colors.grey.shade600,
                          fontSize: 12,
                        ),
                      ),
                    ],
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        Text(
                          CurrencyFormatter.format(
                            item.price,
                            currencyCode: currency,
                          ),
                          style: const TextStyle(
                            color: AppColors.primary,
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                        if (item.comparePrice != null) ...[
                          const SizedBox(width: 6),
                          Text(
                            CurrencyFormatter.format(
                              item.comparePrice!,
                              currencyCode: currency,
                            ),
                            style: TextStyle(
                              color: Colors.grey.shade500,
                              fontSize: 13,
                              decoration: TextDecoration.lineThrough,
                            ),
                          ),
                        ],
                      ],
                    ),
                    if (item.allergens != null && item.allergens!.isNotEmpty)
                      Padding(
                        padding: const EdgeInsets.only(top: 8),
                        child: _AllergenRow(allergens: item.allergens!),
                      ),
                  ],
                ),
              ),
            ],
          ),
          Positioned(
            right: 8,
            bottom: 8,
            child: qty > 0
                ? _QtyControls(item: item, qty: qty)
                : _AddButton(item: item),
          ),
        ],
      ),
    );
  }
}

class _AddButton extends ConsumerWidget {
  const _AddButton({required this.item});

  final MenuItem item;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return Material(
      color: AppColors.primary,
      shape: const CircleBorder(),
      child: InkWell(
        customBorder: const CircleBorder(),
        onTap: () => ref.read(cartNotifierProvider.notifier).addItem(item),
        child: const Padding(
          padding: EdgeInsets.all(8),
          child: Icon(Icons.add, color: Colors.white, size: 20),
        ),
      ),
    );
  }
}

class _QtyControls extends ConsumerWidget {
  const _QtyControls({required this.item, required this.qty});

  final MenuItem item;
  final int qty;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return Container(
      decoration: BoxDecoration(
        color: AppColors.primary,
        borderRadius: BorderRadius.circular(20),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          IconButton(
            icon: const Icon(Icons.remove, color: Colors.white, size: 18),
            onPressed: () =>
                ref.read(cartNotifierProvider.notifier).removeItem(item.id),
          ),
          Text('$qty', style: const TextStyle(color: Colors.white)),
          IconButton(
            icon: const Icon(Icons.add, color: Colors.white, size: 18),
            onPressed: () =>
                ref.read(cartNotifierProvider.notifier).addItem(item),
          ),
        ],
      ),
    );
  }
}

class _AllergenRow extends StatelessWidget {
  const _AllergenRow({required this.allergens});

  final List<String> allergens;

  @override
  Widget build(BuildContext context) {
    final show = allergens.take(4).toList();
    final extra = allergens.length - show.length;
    return Row(
      children: [
        ...show.map(
          (a) => Container(
            width: 20,
            height: 20,
            margin: const EdgeInsets.only(right: 4),
            decoration: BoxDecoration(
              color: AppColors.primary.withValues(alpha: 0.2),
              shape: BoxShape.circle,
            ),
            child: Center(
              child: Text(
                a[0].toUpperCase(),
                style: const TextStyle(fontSize: 10),
              ),
            ),
          ),
        ),
        if (extra > 0)
          Text('+$extra', style: const TextStyle(fontSize: 11)),
      ],
    );
  }
}
