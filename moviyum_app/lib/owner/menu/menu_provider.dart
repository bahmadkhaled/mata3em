import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/category.dart';
import '../../core/models/menu_item.dart';

final menuNotifierProvider =
    AsyncNotifierProvider<MenuNotifier, List<Category>>(MenuNotifier.new);

final itemNotifierProvider =
    AsyncNotifierProvider<ItemNotifier, List<MenuItem>>(ItemNotifier.new);

final selectedBranchIdProvider =
    NotifierProvider<SelectedBranchId, int?>(SelectedBranchId.new);

class MenuNotifier extends AsyncNotifier<List<Category>> {
  int? _branchId;

  @override
  Future<List<Category>> build() async => [];

  Future<void> loadCategories(int branchId) async {
    _branchId = branchId;
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final dio = ref.read(dioProvider);
      final res = await dio.get(
        ApiEndpoints.categories,
        queryParameters: {'branch_id': branchId},
      );
      return (res.data['data'] as List)
          .map((e) => Category.fromJson(e as Map<String, dynamic>))
          .toList();
    });
  }

  Future<void> addCategory(Map<String, dynamic> data) async {
    final dio = ref.read(dioProvider);
    await dio.post(ApiEndpoints.categories, data: data);
    if (_branchId != null) await loadCategories(_branchId!);
  }

  Future<void> updateCategory(int id, Map<String, dynamic> data) async {
    final dio = ref.read(dioProvider);
    await dio.patch('${ApiEndpoints.categories}/$id', data: data);
    if (_branchId != null) await loadCategories(_branchId!);
  }

  Future<void> deleteCategory(int id) async {
    final dio = ref.read(dioProvider);
    await dio.delete('${ApiEndpoints.categories}/$id');
    if (_branchId != null) await loadCategories(_branchId!);
  }

  Future<void> reorderCategories(List<int> ids) async {
    final dio = ref.read(dioProvider);
    await dio.post(
      '${ApiEndpoints.categories}/reorder',
      data: {'ids': ids},
    );
    if (_branchId != null) await loadCategories(_branchId!);
  }
}

class ItemNotifier extends AsyncNotifier<List<MenuItem>> {
  int? _categoryId;

  @override
  Future<List<MenuItem>> build() async => [];

  Future<void> loadItems(int categoryId) async {
    _categoryId = categoryId;
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final dio = ref.read(dioProvider);
      final res = await dio.get(
        ApiEndpoints.items,
        queryParameters: {'category_id': categoryId},
      );
      return (res.data['data'] as List)
          .map((e) => MenuItem.fromJson(e as Map<String, dynamic>))
          .toList();
    });
  }

  Future<void> addItem(Map<String, dynamic> data, {FormData? formData}) async {
    final dio = ref.read(dioProvider);
    if (formData != null) {
      await dio.post(ApiEndpoints.items, data: formData);
    } else {
      await dio.post(ApiEndpoints.items, data: data);
    }
    if (_categoryId != null) await loadItems(_categoryId!);
  }

  Future<void> updateItem(
    int id,
    Map<String, dynamic> data, {
    FormData? formData,
  }) async {
    final dio = ref.read(dioProvider);
    if (formData != null) {
      await dio.post('${ApiEndpoints.items}/$id', data: formData);
    } else {
      await dio.patch('${ApiEndpoints.items}/$id', data: data);
    }
    if (_categoryId != null) await loadItems(_categoryId!);
  }

  Future<void> deleteItem(int id) async {
    final dio = ref.read(dioProvider);
    await dio.delete('${ApiEndpoints.items}/$id');
    if (_categoryId != null) await loadItems(_categoryId!);
  }

  Future<void> toggleAvailability(int id, bool available) async {
    await updateItem(id, {'is_available': available});
  }
}

class SelectedBranchId extends Notifier<int?> {
  @override
  int? build() => null;

  void select(int? id) => state = id;
}
