# Sushi House — Phase 1: MVP

## 1. Project Overview

Sushi House is a single-restaurant sushi e-commerce platform built with:

- Laravel MVC
- MySQL
- Blade
- Tailwind CSS

The goal of Phase 1 is to deliver a functional online ordering system where customers can browse products, add them to a cart, checkout, and track their orders.

The restaurant admin can manage the catalog and process incoming orders.

## 2. Phase 1 Scope

### A. Identity & Access
- [x] User model
- [x] Role model
- [x] Role-user relationship
- [ ] Authentication
- [ ] Authorization and role-based access
- [ ] Customer registration and login
- [ ] Admin login

### B. Catalog
- [x] Category migration and model
- [x] Product migration and model
- [ ] Category management (Admin CRUD)
- [ ] Product management (Admin CRUD)
- [ ] Product image handling
- [ ] Product availability management
- [ ] Customer menu page
- [ ] Product details page

**Business rules:**
- Each product belongs to one category.
- Each product has one fixed price in EGP.
- Products can be marked available or unavailable.
- Product variants and customization are excluded from Phase 1.

### C. Shopping Cart
- [ ] Cart migration and model
- [ ] CartItem migration and model
- [ ] Add product to cart
- [ ] Update product quantity
- [ ] Remove product from cart
- [ ] Calculate cart subtotal
- [ ] Support guest and authenticated carts

### D. Checkout
- [ ] Address migration and model
- [ ] Delivery checkout
- [ ] Pickup checkout
- [ ] Customer contact information
- [ ] Order summary
- [ ] Cash on delivery
- [ ] Validate product availability and prices before checkout

### E. Orders
- [ ] Order migration and model
- [ ] OrderItem migration and model
- [ ] OrderStatusHistory migration and model
- [ ] Create orders using database transactions
- [ ] Preserve product name and price snapshots
- [ ] Generate unique order numbers
- [ ] Customer order history
- [ ] Customer order details and tracking

### F. Admin Dashboard
- [ ] Dashboard overview
- [ ] Manage categories
- [ ] Manage products
- [ ] View all orders
- [ ] View order details
- [ ] Update order status
- [ ] View customers

## 3. Database Tables

| Module | Tables |
|---|---|
| Identity | users, roles, role_user |
| Catalog | categories, products |
| Shopping | carts, cart_items |
| Checkout | addresses |
| Orders | orders, order_items, order_status_histories |

## 4. Main Business Rules

1. Product prices must be retrieved from the database, never trusted from frontend requests.
2. Unavailable products cannot be ordered.
3. Guest checkout must be supported.
4. An order must preserve the product name and price at purchase time.
5. Order creation and order items must use a database transaction.
6. Historical orders must not be deleted when a product is deleted.
7. Delivery and pickup must both be supported.
8. EGP is the application currency.
9. Cash on delivery is the initial payment method.

## 5. Development Milestones

### Milestone 1 — Foundation
- Complete migrations and models.
- Define Eloquent relationships.
- Create factories and seeders.
- Configure authentication and authorization.

### Milestone 2 — Catalog
- Implement admin category CRUD.
- Implement admin product CRUD.
- Implement customer menu and product details.
- Implement image uploads.

### Milestone 3 — Shopping Cart
- Implement guest cart.
- Implement authenticated cart.
- Implement cart operations and subtotal calculation.

### Milestone 4 — Checkout and Orders
- Implement delivery and pickup checkout.
- Implement order creation.
- Implement order items and status history.
- Implement customer order history.

### Milestone 5 — Admin Order Management
- Implement order listing and filtering.
- Implement order details.
- Implement order status updates.

### Milestone 6 — Testing and Release
- Validate all customer workflows.
- Test guest and authenticated checkout.
- Test authorization.
- Test database transactions.
- Test responsive layouts.
- Prepare production deployment.

## 6. Excluded From Phase 1

These features are reserved for future phases:

- Product variants and sizes.
- Product customization and add-ons.
- Online payment gateways.
- Coupon and discount management.
- Customer reviews and ratings.
- Ingredient inventory management.
- Advanced delivery zones.
- Notifications.
- Advanced restaurant settings.

## 7. Phase 1 Completion Criteria

Phase 1 is complete when:

- Customers can browse the menu.
- Customers can add products to their cart.
- Guests and authenticated users can checkout.
- Customers can choose delivery or pickup.
- Orders are stored correctly.
- Customers can view their orders.
- Admins can manage products and categories.
- Admins can process orders and update their statuses.
- Core workflows pass testing.