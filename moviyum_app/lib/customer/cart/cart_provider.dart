import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/models/menu_item.dart';
import 'cart_item.dart';

final cartNotifierProvider =
    NotifierProvider<CartNotifier, List<CartLine>>(CartNotifier.new);

class CartNotifier extends Notifier<List<CartLine>> {
  @override
  List<CartLine> build() => [];

  void addItem(MenuItem item) {
    final index = state.indexWhere((l) => l.item.id == item.id);
    if (index >= 0) {
      final updated = [...state];
      updated[index] = updated[index].copyWith(
        quantity: updated[index].quantity + 1,
      );
      state = updated;
    } else {
      state = [...state, CartLine(item: item, quantity: 1)];
    }
  }

  void removeItem(int itemId) {
    final index = state.indexWhere((l) => l.item.id == itemId);
    if (index < 0) return;
    final line = state[index];
    if (line.quantity <= 1) {
      state = state.where((l) => l.item.id != itemId).toList();
    } else {
      final updated = [...state];
      updated[index] = line.copyWith(quantity: line.quantity - 1);
      state = updated;
    }
  }

  void clearCart() => state = [];
}
