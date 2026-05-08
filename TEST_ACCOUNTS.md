# Test Accounts for Destiny Library System

## Default Password
**All accounts use the same password:** `password123`

---

## Assistant Librarian Accounts

### 1. Sarah Johnson
- **Email:** `sarah.librarian@library.com`
- **Role:** Assistant Librarian
- **Member ID:** LIB2026001
- **Phone:** 555-0101
- **Address:** 123 Library Lane, Book City, BC 12345
- **Membership:** Valid for 2 years
- **Test Scenarios:** 
  - Catalog management
  - Member services
  - Circulation desk operations
  - Reports generation

### 2. Michael Chen
- **Email:** `michael.librarian@library.com`
- **Role:** Assistant Librarian
- **Member ID:** LIB2026002
- **Phone:** 555-0102
- **Address:** 456 Catalog Avenue, Book City, BC 12345
- **Membership:** Valid for 2 years
- **Test Scenarios:**
  - Book acquisition
  - Inventory control
  - Overdue book management
  - Fine collection

### 3. Emily Rodriguez
- **Email:** `emily.librarian@library.com`
- **Role:** Assistant Librarian
- **Member ID:** LIB2026003
- **Phone:** 555-0103
- **Address:** 789 Circulation Boulevard, Book City, BC 12345
- **Membership:** Valid for 2 years
- **Test Scenarios:**
  - Interlibrary loans
  - Serials management
  - Advanced reporting
  - System settings testing

---

## Borrower/Student Accounts

### Active Students

#### 1. John Smith
- **Email:** `john.smith@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026001
- **Phone:** 555-0201
- **Membership:** Expires in 6 months
- **Test Scenarios:** Normal borrowing, profile updates, catalog search

#### 2. Jane Doe
- **Email:** `jane.doe@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026002
- **Phone:** 555-0202
- **Membership:** Expires in 8 months
- **Test Scenarios:** Book holds, renewals, borrowing history

#### 3. Robert Johnson
- **Email:** `robert.johnson@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026003
- **Phone:** 555-0203
- **Membership:** Expires in 4 months
- **Test Scenarios:** Multiple book borrowing, due date management

### Students with Overdue Books (for testing overdue notifications)

#### 4. Alice Williams
- **Email:** `alice.williams@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026004
- **Phone:** 555-0204
- **Membership:** Expires in 3 months
- **Test Scenarios:** Overdue book handling, fine payment, renewal restrictions

#### 5. David Brown
- **Email:** `david.brown@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026005
- **Phone:** 555-0205
- **Membership:** Expires in 5 months
- **Test Scenarios:** Multiple overdue books, account suspension testing

### Expired Membership Accounts (for testing renewal)

#### 6. Jennifer Martinez
- **Email:** `jennifer.martinez@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026006
- **Phone:** 555-0206
- **Membership:** **EXPIRED** (expired 1 month ago)
- **Test Scenarios:** Access restrictions, renewal process, blocked borrowing

#### 7. William Davis
- **Email:** `william.davis@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026007
- **Phone:** 555-0207
- **Membership:** **EXPIRED** (expired 2 months ago)
- **Test Scenarios:** Long-expired account handling, reactivation testing

### New Students (for testing new user experience)

#### 8. Sophia Taylor
- **Email:** `sophia.taylor@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026008
- **Phone:** 555-0208
- **Membership:** Expires in 1 year
- **Account Age:** 5 days old
- **Test Scenarios:** First-time borrowing, profile completion, tutorial flow

#### 9. James Anderson
- **Email:** `james.anderson@student.edu`
- **Role:** Borrower
- **Member ID:** STU2026009
- **Phone:** 555-0209
- **Membership:** Expires in 1 year
- **Account Age:** 2 days old
- **Test Scenarios:** Brand new user onboarding, catalog browsing

### Faculty Members (for testing extended privileges)

#### 10. Dr. Patricia Wilson
- **Email:** `patricia.wilson@faculty.edu`
- **Role:** Borrower
- **Member ID:** FAC2026001
- **Phone:** 555-0301
- **Membership:** Expires in 3 years
- **Account Age:** 1 year old
- **Test Scenarios:** Extended borrowing periods, research privileges

#### 11. Prof. Thomas Moore
- **Email:** `thomas.moore@faculty.edu`
- **Role:** Borrower
- **Member ID:** FAC2026002
- **Phone:** 555-0302
- **Membership:** Expires in 3 years
- **Account Age:** 10 months old
- **Test Scenarios:** Faculty-specific features, academic resource access

---

## How to Run the Seeder

### Method 1: Using Artisan Command
```bash
php artisan db:seed --class=TestAccountsSeeder
```

### Method 2: Add to DatabaseSeeder
Add this to `database/seeders/DatabaseSeeder.php`:
```php
public function run(): void
{
    $this->call(TestAccountsSeeder::class);
}
```
Then run:
```bash
php artisan db:seed
```

---

## Testing Scenarios

### Librarian Testing
1. **Login:** Use any librarian account
2. **Dashboard Access:** Verify librarian dashboard loads
3. **Book Management:** Add, edit, delete books
4. **Member Management:** View and manage member accounts
5. **Circulation:** Process book checkouts and returns
6. **Reports:** Generate various library reports
7. **Overdue Management:** Handle overdue books and fines

### Borrower Testing
1. **Active Students:** Normal borrowing, holds, renewals
2. **Overdue Students:** Test overdue notifications and restrictions
3. **Expired Members:** Test access restrictions and renewal
4. **New Students:** Test first-time user experience
5. **Faculty:** Test extended borrowing privileges

### Cross-Role Testing
1. **Access Control:** Verify users can only access their role-appropriate features
2. **Data Privacy:** Ensure users can only see their own information
3. **Workflow Testing:** Test complete borrowing/return cycles
4. **Permission Testing:** Verify role-based restrictions work properly

---

## Quick Reference

| Role | Email | Password | Member ID | Status |
|------|-------|----------|-----------|--------|
| Assistant Librarian | sarah.librarian@library.com | password123 | LIB2026001 | Active |
| Assistant Librarian | michael.librarian@library.com | password123 | LIB2026002 | Active |
| Assistant Librarian | emily.librarian@library.com | password123 | LIB2026003 | Active |
| Student | john.smith@student.edu | password123 | STU2026001 | Active |
| Student | jane.doe@student.edu | password123 | STU2026002 | Active |
| Student | alice.williams@student.edu | password123 | STU2026004 | Overdue |
| Student | jennifer.martinez@student.edu | password123 | STU2026006 | Expired |
| Faculty | patricia.wilson@faculty.edu | password123 | FAC2026001 | Active |

---

## Notes
- All accounts use the same password for easy testing
- Email addresses are designed to be memorable and indicate the role
- Member IDs follow a pattern: LIB (librarian), STU (student), FAC (faculty)
- Account creation dates are set to test different scenarios
- Membership expiry dates test various validation scenarios
