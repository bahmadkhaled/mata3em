import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/models/category.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/currency_formatter.dart';
import '../../core/widgets/error_view.dart';
import 'category_form.dart';
import 'item_form.dart';
import 'menu_provider.dart';

class MenuTab extends ConsumerStatefulWidget {
  const MenuTab({super.key});

  @override
  ConsumerState<MenuTab> createState() => _MenuTabState();
}

class _MenuTabState extends ConsumerState<MenuTab> {
  int? _selectedCategoryId;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final branchId = ref.read(selectedBranchIdProvider);
      if (branchId != null) {
        ref.read(menuNotifierProvider.notifier).loadCategories(branchId);
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final categoriesAsync = ref.watch(menuNotifierProvider);
    final itemsAsync = ref.watch(itemNotifierProvider);
    final branchId = ref.watch(selectedBranchIdProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Menu'),
        actions: [
          if (branchId == null)
            TextButton(
              onPressed: () => _pickBranch(context),
              child: const Text('Select branch'),
            ),
        ],
      ),
      body: branchId == null
          ? const Center(child: Text('Select a branch from Branches tab first'))
          : Row(
              children: [
                SizedBox(
                  width: 140,
                  child: categoriesAsync.when(
                    loading: () =>
                        const Center(child: CircularProgressIndicator()),
                    error: (e, _) => ErrorView(message: e.toString()),
                    data: (categories) => ListView.builder(
                      itemCount: categories.length,
                      itemBuilder: (context, i) {
                        final cat = categories[i];
                        final selected = _selectedCategoryId == cat.id;
                        return ListTile(
                          selected: selected,
                          title: Text(cat.name, maxLines: 1),
                          subtitle: Text('${cat.itemsCount} items'),
                          onTap: () {
                            setState(() => _selectedCategoryId = cat.id);
                            ref
                                .read(itemNotifierProvider.notifier)
                                .loadItems(cat.id);
                          },
                          trailing: IconButton(
                            icon: const Icon(Icons.edit, size: 18),
                            onPressed: () => _editCategory(cat),
                          ),
                        );
                      },
                    ),
                  ),
                ),
                const VerticalDivider(width: 1),
                Expanded(
                  child: _selectedCategoryId == null
                      ? const Center(child: Text('Select a category'))
                      : itemsAsync.when(
                          loading: () => const Center(
                            child: CircularProgressIndicator(),
                          ),
                          error: (e, _) => ErrorView(message: e.toString()),
                          data: (items) => GridView.builder(
                            padding: const EdgeInsets.all(12),
                            gridDelegate:
                                const SliverGridDelegateWithFixedCrossAxisCount(
                              crossAxisCount: 2,
                              childAspectRatio: 0.75,
                              crossAxisSpacing: 8,
                              mainAxisSpacing: 8,
                            ),
                            itemCount: items.length,
                            itemBuilder: (context, i) {
                              final item = items[i];
                              return Card(
                                clipBehavior: Clip.antiAlias,
                                child: InkWell(
                                  onLongPress: () =>
                                      _itemOptions(context, item.id),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.stretch,
                                    children: [
                                      Expanded(
                                        child: item.thumbUrl != null
                                            ? CachedNetworkImage(
                                                imageUrl: item.thumbUrl!,
                                                fit: BoxFit.cover,
                                              )
                                            : Container(
                                                color: Colors.grey.shade200,
                                                child: const Icon(
                                                  Icons.restaurant,
                                                  size: 40,
                                                ),
                                              ),
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.all(8),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              item.name,
                                              maxLines: 1,
                                              overflow: TextOverflow.ellipsis,
                                              style: const TextStyle(
                                                fontWeight: FontWeight.bold,
                                              ),
                                            ),
                                            Text(
                                              CurrencyFormatter.format(
                                                item.price,
                                              ),
                                              style: const TextStyle(
                                                color: AppColors.primary,
                                              ),
                                            ),
                                            Switch(
                                              value: item.isAvailable,
                                              onChanged: (v) => ref
                                                  .read(itemNotifierProvider
                                                      .notifier)
                                                  .toggleAvailability(
                                                      item.id, v),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            },
                          ),
                        ),
                ),
              ],
            ),
      floatingActionButton: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          FloatingActionButton.small(
            heroTag: 'add_cat',
            onPressed: branchId == null ? null : _addCategory,
            child: const Icon(Icons.category),
          ),
          const SizedBox(height: 8),
          FloatingActionButton(
            heroTag: 'add_item',
            onPressed: _selectedCategoryId == null ? null : _addItem,
            child: const Icon(Icons.add),
          ),
        ],
      ),
    );
  }

  void _pickBranch(BuildContext context) {}

  void _addCategory() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (_) => CategoryFormSheet(
        onSave: (data, image) async {
          final branchId = ref.read(selectedBranchIdProvider)!;
          data['branch_id'] = branchId;
          await ref.read(menuNotifierProvider.notifier).addCategory(data);
        },
      ),
    );
  }

  void _editCategory(Category cat) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (_) => CategoryFormSheet(
        initialName: cat.name,
        onSave: (data, _) async {
          await ref
              .read(menuNotifierProvider.notifier)
              .updateCategory(cat.id, data);
        },
      ),
    );
  }

  void _addItem() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (_) => ItemFormSheet(
        onSave: (data) async {
          data['category_id'] = _selectedCategoryId;
          await ref.read(itemNotifierProvider.notifier).addItem(data);
        },
      ),
    );
  }

  void _itemOptions(BuildContext context, int itemId) {
    showModalBottomSheet(
      context: context,
      builder: (ctx) => SafeArea(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            ListTile(
              leading: const Icon(Icons.edit),
              title: const Text('Edit'),
              onTap: () {
                Navigator.pop(ctx);
                // open edit form
              },
            ),
            ListTile(
              leading: const Icon(Icons.delete, color: AppColors.error),
              title: const Text('Delete'),
              onTap: () async {
                Navigator.pop(ctx);
                await ref.read(itemNotifierProvider.notifier).deleteItem(itemId);
              },
            ),
          ],
        ),
      ),
    );
  }
}
