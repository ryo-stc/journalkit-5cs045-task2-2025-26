-- JournalKit sample data. 
-- Run after schema.sql and seed.sql, because it needs their accounts and categories.
USE journalkit;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


INSERT INTO `transaction_type` (`transaction_type_id`, `slug`, `title`, `summary`, `applies_when`, `does_not_apply_when`, `category_id`, `vat_applicable`, `status`, `last_reviewed`) VALUES
(1, 'credit-sale-with-vat', 'Credit sale with VAT (GST)', 'Record a sale where the customer pays later.', 'You issue an invoice and the customer pays on credit terms.', 'The customer pays in full at the time of sale.', 1, 1, 'reviewed', '2026-11-10'),
(2, 'draft-example', 'Draft example entry', 'A draft used to test that visitors cannot see it.', 'Testing only.', 'Testing only.', 1, 0, 'draft', NULL),
(3, 'credit-purchase-with-vat', 'Credit purchase with VAT (GST)', 'Record a purchase where you pay the supplier later.', 'You receive a supplier invoice for goods and the payment is due later.', 'You pay the supplier in full at the time of purchase.', 2, 1, 'reviewed', '2026-11-29'),
(4, 'customer-payment-received', 'Customer payment received', 'Record money received from a customer for an invoice issued earlier.', 'A customer pays all or part of an invoice that is already recorded as a receivable.', 'The sale and the payment happen at the same time. Record that as a cash sale.', 8, 0, 'reviewed', '2026-11-29'),
(5, 'monthly-salaries-and-contributions', 'Monthly salaries and contributions', 'Record the salary cost for the month, including the employer\'s share of contributions.', 'Payroll is processed for the month but the salaries and contributions are paid later.', 'You pay the salaries from the bank on the same day you record them. In that case, credit Cash at Bank instead of Salaries Payable.', 4, 0, 'reviewed', '2026-11-29'),
(6, 'purchase-of-equipment', 'Purchase of equipment', 'Record the purchase of equipment that will be used for more than one year.', 'You buy equipment for the business and pay from the bank.', 'The item is small and used up quickly. Record that as an expense instead.', 5, 1, 'draft', NULL),
(7, 'director-loan-to-company', 'Director lends money to the company', 'Record money that a director pays into the company, which the company must pay back later.', 'A director transfers their own money to the company bank account as a loan, and no new shares are issued for it.', 'The director invests money in exchange for shares. Record that as share capital instead.', 7, 0, 'reviewed', '2026-11-29'),
(8, 'pay-gst-to-tax-authority', 'Pay GST to the tax authority', 'Settle the GST owed for the period by offsetting the GST you charged against the GST you paid, and paying the difference.', 'The GST charged to customers is more than the GST paid to suppliers for the period, and you pay the difference from the bank.', 'The GST paid to suppliers is more than the GST charged. In that case you are owed a refund and the sides change.', 3, 1, 'reviewed', '2026-11-29');

INSERT INTO `transaction_type_line` (`transaction_type_line_id`, `transaction_type_id`, `line_order`, `account_id`, `side`, `amount_description`, `condition_note`) VALUES
(99, 1, 1, 3, 'debit', 'Invoice total including VAT (GST)', NULL),
(100, 1, 2, 17, 'credit', 'Invoice total before VAT (GST)', NULL),
(101, 1, 3, 9, 'credit', 'VAT (GST) charged on the invoice', 'Only if the sale is taxable'),
(102, 3, 1, 5, 'debit', 'Invoice total before VAT (GST)', NULL),
(103, 3, 2, 10, 'debit', 'VAT (GST) charged by the supplier', NULL),
(104, 3, 3, 8, 'credit', 'Invoice total including VAT (GST)', NULL),
(105, 4, 1, 1, 'debit', 'Amount received', NULL),
(106, 4, 2, 3, 'credit', 'Amount received', 'If the customer pays only part of the invoice, use the amount actually received.'),
(107, 5, 1, 20, 'debit', 'Gross salaries for the month', NULL),
(108, 5, 2, 21, 'debit', 'Employer share of contributions', NULL),
(109, 5, 3, 12, 'credit', 'Net salaries owed to employees', NULL),
(110, 5, 4, 13, 'credit', 'Employee and employer contributions owed', NULL),
(111, 6, 1, 6, 'debit', 'Purchase price before VAT (GST)', NULL),
(112, 6, 2, 10, 'debit', 'VAT (GST) charged by the supplier', NULL),
(113, 6, 3, 1, 'credit', 'Total paid including VAT (GST)', NULL),
(114, 7, 1, 1, 'debit', 'Amount received from the director', NULL),
(115, 7, 2, 14, 'credit', 'Amount owed back to the director', NULL),
(116, 8, 1, 9, 'debit', 'GST charged to customers in the period', NULL),
(117, 8, 2, 10, 'credit', 'GST paid to suppliers in the period', NULL),
(118, 8, 3, 1, 'credit', 'Net GST paid to the tax authority', NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
