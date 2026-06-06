import 'package:freezed_annotation/freezed_annotation.dart';

part 'menu_item.freezed.dart';
part 'menu_item.g.dart';

@freezed
class MenuItem with _$MenuItem {
  const factory MenuItem({
    required int id,
    required String name,
    String? description,
    required double price,
    double? comparePrice,
    required bool isAvailable,
    required bool isFeatured,
    List<String>? allergens,
    int? calories,
    required int sortOrder,
    List<String>? images,
    String? thumbUrl,
  }) = _MenuItem;

  factory MenuItem.fromJson(Map<String, dynamic> json) =>
      _$MenuItemFromJson(json);
}
