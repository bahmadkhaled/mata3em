import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/qr_code.dart';

final qrNotifierProvider =
    AsyncNotifierProvider<QrNotifier, List<QrCode>>(QrNotifier.new);

final qrBranchIdProvider =
    NotifierProvider<QrBranchId, int?>(QrBranchId.new);

class QrNotifier extends AsyncNotifier<List<QrCode>> {
  int? _branchId;

  @override
  Future<List<QrCode>> build() async => [];

  Future<void> loadForBranch(int branchId) async {
    _branchId = branchId;
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() async {
      final dio = ref.read(dioProvider);
      final res = await dio.get(
        ApiEndpoints.qrCodes,
        queryParameters: {'branch_id': branchId},
      );
      return (res.data['data'] as List)
          .map((e) => QrCode.fromJson(e as Map<String, dynamic>))
          .toList();
    });
  }

  Future<void> create(String label, int branchId) async {
    final dio = ref.read(dioProvider);
    await dio.post(
      ApiEndpoints.qrCodes,
      data: {'label': label, 'branch_id': branchId},
    );
    await loadForBranch(branchId);
  }
}

class QrBranchId extends Notifier<int?> {
  @override
  int? build() => null;

  void select(int? id) => state = id;
}
