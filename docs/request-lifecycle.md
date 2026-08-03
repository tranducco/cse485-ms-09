# Vòng đời Request trong Laravel (Ví dụ: GET /admin/products)

┌──────────┐   HTTP GET /admin/products
│ Browser  │ ───────────────────────────► ┌──────────────────┐
└──────────┘                              │ public/index.php │
                                          └────────┬─────────┘
                                                   │
                                          ┌────────▼─────────┐
                                          │ Bootstrap        │
                                          │ (Load .env, ...) │
                                          └────────┬─────────┘
                                                   │
                                          ┌────────▼─────────┐
                                          │ Middleware       │
                                          └────────┬─────────┘
                                                   │
                                          ┌────────▼─────────┐
                                          │ Router           │
                                          │ (routes/web.php) │
                                          └────────┬─────────┘
                                                   │
                                          ┌────────▼──────────────┐
                                          │ ProductController     │
                                          │ @index                │
                                          └────────┬──────────────┘
                                                   │
                                          ┌────────▼──────────────┐
                                          │ Response (Blade HTML) │
                                          └───────────────────────┘