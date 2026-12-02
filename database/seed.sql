-- JournalKit seed data. 
-- Run after schema.sql because it depends on the schema being present.
USE journalkit;

INSERT INTO account_type (account_type_id, name) VALUES
  (1, 'Asset'),
  (2, 'Liability'),
  (3, 'Equity'),
  (4, 'Income'),
  (5, 'Expense');

INSERT INTO category (name) VALUES
  ('Sales and receivables'),
  ('Purchases and payables'),
  ('VAT (GST)'),
  ('Payroll'),
  ('Fixed assets'),
  ('Accruals and prepayments'),
  ('Equity and directors'),
  ('Banking and cash');

-- Starter accounts. Account type ids: 1 Asset, 2 Liability, 3 Equity, 4 Income, 5 Expense.
INSERT INTO account (name, account_type_id, normal_balance, description) VALUES
  ('Cash at Bank', 1, 'debit', 'Money held in the business bank account.'),
  ('Petty Cash', 1, 'debit', 'Small cash to be used for minor expenses.'),
  ('Trade Receivables', 1, 'debit', 'Amounts customers owe for goods or services sold on credit.'),
  ('Prepayments', 1, 'debit', 'Expenses paid in advance that relate to a future period.'),
  ('Inventory', 1, 'debit', 'Goods held for resale.'),
  ('Equipment (Cost)', 1, 'debit', 'Purchase cost of equipment used in the business for more than one year.'),
  ('Accumulated Depreciation', 1, 'credit', 'Total depreciation charged so far on fixed assets. It reduces the carrying amount.'),
  ('Trade Payables', 2, 'credit', 'Amounts the business owes to suppliers for purchases on credit.'),
  ('VAT (GST) Output', 2, 'credit', 'Tax charged to customers on sales and owed to the tax authority.'),
  ('VAT (GST) Input', 1, 'debit', 'Tax paid to suppliers that can be claimed back from the tax authority.'),
  ('Accruals', 2, 'credit', 'Expenses incurred but not yet invoiced or paid.'),
  ('Salaries Payable', 2, 'credit', 'Net wages owed to employees but not yet paid.'),
  ('Payroll Contributions Payable', 2, 'credit', 'Social security owed to the authority or fund.'),
  ('Director Loan', 2, 'credit', 'Money owed by the business to a director.'),
  ('Share Capital', 3, 'credit', 'Money invested by shareholders in exchange for shares.'),
  ('Retained Earnings', 3, 'credit', 'Accumulated profits kept in the business.'),
  ('Revenue', 4, 'credit', 'Income from selling goods or services in the ordinary course of business.'),
  ('Interest Income', 4, 'credit', 'Interest earned, for example, on bank deposits.'),
  ('Cost of Sales', 5, 'debit', 'Direct cost of goods or services sold.'),
  ('Salary Expense', 5, 'debit', 'Gross wages and salaries earned by employees.'),
  ('Employer Contributions Expense', 5, 'debit', 'Employer share of social security.'),
  ('Rent Expense', 5, 'debit', 'Cost of renting premises.'),
  ('Depreciation Expense', 5, 'debit', 'Portion of a fixed asset cost charged to the period.'),
  ('Bank Charges', 5, 'debit', 'Fees charged by the bank.');

-- Admin and editor users. Do not commit a real password.
-- Generate a hash on your machine, and paste it below in place of the placeholder:
-- php -r "echo password_hash('your-password-here', PASSWORD_DEFAULT), PHP_EOL;"
INSERT INTO `user` (username, password_hash, role) VALUES
  ('admin', 'REPLACE_WITH_PASSWORD_HASH', 'admin'),
  ('editor', 'REPLACE_WITH_PASSWORD_HASH', 'editor');
