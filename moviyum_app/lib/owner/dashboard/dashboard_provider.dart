import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/analytics_summary.dart';

final dashboardNotifierProvider =
    AsyncNotifierProvider<DashboardNotifier, DashboardSummary>(
  DashboardNotifier.new,
);

class DashboardNotifier extends AsyncNotifier<DashboardSummary> {
  @override
  Future<DashboardSummary> build() => _fetch();

  Future<DashboardSummary> _fetch() async {
    final dio = ref.read(dioProvider);
    final res = await dio.get(ApiEndpoints.dashboard);
    return DashboardSummary.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(_fetch);
  }
}
