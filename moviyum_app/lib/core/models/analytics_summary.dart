import 'package:freezed_annotation/freezed_annotation.dart';

import 'branch.dart';
import 'category.dart';
import 'qr_code.dart';
import 'tenant.dart';

part 'analytics_summary.freezed.dart';
part 'analytics_summary.g.dart';

@freezed
class AnalyticsSummary with _$AnalyticsSummary {
  const factory AnalyticsSummary({
    @Default(0) int totalScans,
    @Default(0) int menuViews,
    @Default(0) int whatsappClicks,
    @Default(0.0) double clickThroughRate,
    @Default([]) List<AnalyticsDataPoint> chartData,
    @Default([]) List<TopQrCode> topQrCodes,
  }) = _AnalyticsSummary;

  factory AnalyticsSummary.fromJson(Map<String, dynamic> json) =>
      _$AnalyticsSummaryFromJson(json);
}

@freezed
class AnalyticsDataPoint with _$AnalyticsDataPoint {
  const factory AnalyticsDataPoint({
    required String date,
    @Default(0) int scans,
  }) = _AnalyticsDataPoint;

  factory AnalyticsDataPoint.fromJson(Map<String, dynamic> json) =>
      _$AnalyticsDataPointFromJson(json);
}

@freezed
class TopQrCode with _$TopQrCode {
  const factory TopQrCode({
    required String label,
    @Default(0) int scans,
  }) = _TopQrCode;

  factory TopQrCode.fromJson(Map<String, dynamic> json) =>
      _$TopQrCodeFromJson(json);
}

@freezed
class DashboardSummary with _$DashboardSummary {
  const factory DashboardSummary({
    @Default(0) int branches,
    @Default(0) int items,
    @Default(0) int qrCodes,
    @Default(0) int scansToday,
    @Default(0) int itemsUsed,
    @Default(100) int itemsLimit,
    String? restaurantName,
  }) = _DashboardSummary;

  factory DashboardSummary.fromJson(Map<String, dynamic> json) =>
      _$DashboardSummaryFromJson(json);
}

@freezed
class PublicMenu with _$PublicMenu {
  const factory PublicMenu({
    required Tenant tenant,
    required Branch branch,
    QrCode? qrCode,
    @Default([]) List<Category> categories,
    @Default('USD') String currency,
    @Default('en') String locale,
  }) = _PublicMenu;

  factory PublicMenu.fromJson(Map<String, dynamic> json) =>
      _$PublicMenuFromJson(json);
}
