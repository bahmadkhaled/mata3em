import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/branch.dart';

final branchesNotifierProvider =
    AsyncNotifierProvider<BranchesNotifier, List<Branch>>(
  BranchesNotifier.new,
);

class BranchesNotifier extends AsyncNotifier<List<Branch>> {
  @override
  Future<List<Branch>> build() => _fetch();

  Future<List<Branch>> _fetch() async {
    final dio = ref.read(dioProvider);
    final res = await dio.get(ApiEndpoints.branches);
    return (res.data['data'] as List)
        .map((e) => Branch.fromJson(e as Map<String, dynamic>))
        .toList();
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(_fetch);
  }

  Future<void> create(Map<String, dynamic> data) async {
    final dio = ref.read(dioProvider);
    await dio.post(ApiEndpoints.branches, data: data);
    await refresh();
  }

  Future<void> updateBranch(int id, Map<String, dynamic> data) async {
    final dio = ref.read(dioProvider);
    await dio.patch('${ApiEndpoints.branches}/$id', data: data);
    await refresh();
  }

  Future<void> delete(int id) async {
    final dio = ref.read(dioProvider);
    await dio.delete('${ApiEndpoints.branches}/$id');
    await refresh();
  }

  Future<void> toggleActive(int id, bool active) async {
    await updateBranch(id, {'is_active': active});
  }
}
