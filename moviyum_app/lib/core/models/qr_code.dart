import 'package:freezed_annotation/freezed_annotation.dart';

part 'qr_code.freezed.dart';
part 'qr_code.g.dart';

@freezed
class QrCode with _$QrCode {
  const factory QrCode({
    required int id,
    required String label,
    required String menuUrl,
    required String token,
    @Default(0) int scansCount,
    int? branchId,
  }) = _QrCode;

  factory QrCode.fromJson(Map<String, dynamic> json) => _$QrCodeFromJson(json);
}
