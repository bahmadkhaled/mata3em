import 'package:freezed_annotation/freezed_annotation.dart';

part 'branch.freezed.dart';
part 'branch.g.dart';

@freezed
class Branch with _$Branch {
  const factory Branch({
    required int id,
    required String name,
    String? phone,
    String? whatsapp,
    String? address,
    String? mapsUrl,
    @Default(true) bool isActive,
    @Default(false) bool isOpenNow,
    Map<String, dynamic>? openingHours,
  }) = _Branch;

  factory Branch.fromJson(Map<String, dynamic> json) => _$BranchFromJson(json);
}
