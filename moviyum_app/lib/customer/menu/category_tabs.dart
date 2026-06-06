import 'package:flutter/material.dart';

import '../../core/models/category.dart';
import '../../core/theme/app_theme.dart';

class CategoryTabs extends StatelessWidget implements PreferredSizeWidget {
  const CategoryTabs({
    super.key,
    required this.categories,
    required this.controller,
    required this.onTap,
  });

  final List<Category> categories;
  final TabController controller;
  final ValueChanged<int> onTap;

  @override
  Size get preferredSize => const Size.fromHeight(48);

  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.white,
      elevation: 1,
      child: TabBar(
        controller: controller,
        isScrollable: true,
        labelColor: AppColors.primary,
        unselectedLabelColor: Colors.grey,
        indicatorColor: AppColors.primary,
        onTap: onTap,
        tabs: categories.map((c) => Tab(text: c.name)).toList(),
      ),
    );
  }
}
