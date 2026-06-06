import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/analytics_summary.dart';

enum AnalyticsRange { sevenDays, thirtyDays, month }

final analyticsRangeNotifierProvider =
    NotifierProvider<AnalyticsRangeNotifier, AnalyticsRange>(
  AnalyticsRangeNotifier.new,
);

final analyticsNotifierProvider =
    AsyncNotifierProvider<AnalyticsNotifier, AnalyticsSummary>(
  AnalyticsNotifier.new,
);

class AnalyticsRangeNotifier extends Notifier<AnalyticsRange> {
  @override
  AnalyticsRange build() => AnalyticsRange.sevenDays;

  void setRange(AnalyticsRange range) => state = range;
}

class AnalyticsNotifier extends AsyncNotifier<AnalyticsSummary> {
  @override
  Future<AnalyticsSummary> build() {
    ref.watch(analyticsRangeNotifierProvider);
    return _fetch();
  }

  Future<AnalyticsSummary> _fetch() async {
    final range = ref.read(analyticsRangeNotifierProvider);
    final dio = ref.read(dioProvider);
    final res = await dio.get(
      ApiEndpoints.analytics,
      queryParameters: {'range': range.name},
    );
    return AnalyticsSummary.fromJson(res.data['data'] as Map<String, dynamic>);
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(_fetch);
  }
}
