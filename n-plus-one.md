# Báo Cáo Đo Lường & Giải Thích N+1 Query

## 1. Khi dùng Product::all() + lặp foreach (Gây ra N+1 Query)
- **Mã nguồn:**
  ```php
  $products = Product::all();
  foreach ($products as$p) {
      echo $p->category->name;
  }