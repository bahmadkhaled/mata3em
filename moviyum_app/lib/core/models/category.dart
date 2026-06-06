import 'package:freezed_annotation/freezed_annotation.dart';

import 'menu_item.dart';

part 'category.freezed.dart';
part 'category.g.dart';

@freezed
class Category with _$Category {
  const factory Category({
    required int id,
    required String name,
    String? description,
    String? imageUrl,
    required int sortOrder,
    @Default(0) int itemsCount,
    @Default([]) List<MenuItem> items,
  }) = _Category;

  factory Category.fromJson(Map<String, dynamic> json) =>
      _$CategoryFromJson(json);
}
