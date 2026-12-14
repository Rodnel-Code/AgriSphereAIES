-- Run once on the selected existing AgriSphere database. Preserve business and audit history.

ALTER TABLE registrations
  DROP FOREIGN KEY registrations_ibfk_4,
  ADD CONSTRAINT fk_registrations_decided_by_history FOREIGN KEY (decided_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE reset_requests
  DROP FOREIGN KEY reset_requests_ibfk_4,
  ADD CONSTRAINT fk_reset_requests_reviewed_by_history FOREIGN KEY (reviewed_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE credentials
  DROP FOREIGN KEY credentials_ibfk_3,
  ADD CONSTRAINT fk_credentials_issued_by_history FOREIGN KEY (issued_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE audit_events
  DROP FOREIGN KEY audit_events_ibfk_1,
  ADD CONSTRAINT fk_audit_events_actor_id_history FOREIGN KEY (actor_id) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE sales_orders
  DROP FOREIGN KEY sales_orders_ibfk_3,
  MODIFY created_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_sales_orders_created_by_history FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE purchase_orders
  DROP FOREIGN KEY purchase_orders_ibfk_3,
  MODIFY created_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_purchase_orders_created_by_history FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE receipts
  DROP FOREIGN KEY receipts_ibfk_4,
  MODIFY received_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_receipts_received_by_history FOREIGN KEY (received_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE inspections
  DROP FOREIGN KEY inspections_ibfk_2,
  MODIFY inspector_id BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_inspections_inspector_id_history FOREIGN KEY (inspector_id) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE transfers
  DROP FOREIGN KEY transfers_ibfk_5,
  MODIFY requested_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_transfers_requested_by_history FOREIGN KEY (requested_by) REFERENCES users (id) ON DELETE SET NULL,
  DROP FOREIGN KEY transfers_ibfk_6,
  ADD CONSTRAINT fk_transfers_dispatched_by_history FOREIGN KEY (dispatched_by) REFERENCES users (id) ON DELETE SET NULL,
  DROP FOREIGN KEY transfers_ibfk_7,
  ADD CONSTRAINT fk_transfers_received_by_history FOREIGN KEY (received_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE shipments
  DROP FOREIGN KEY shipments_ibfk_2,
  ADD CONSTRAINT fk_shipments_packed_by_history FOREIGN KEY (packed_by) REFERENCES users (id) ON DELETE SET NULL,
  DROP FOREIGN KEY shipments_ibfk_3,
  ADD CONSTRAINT fk_shipments_dispatched_by_history FOREIGN KEY (dispatched_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE supplier_returns
  DROP FOREIGN KEY supplier_returns_ibfk_3,
  ADD CONSTRAINT fk_supplier_returns_handled_by_history FOREIGN KEY (handled_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE stock_movements
  DROP FOREIGN KEY stock_movements_ibfk_6,
  MODIFY actor_id BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_stock_movements_actor_id_history FOREIGN KEY (actor_id) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE tickets
  DROP FOREIGN KEY tickets_ibfk_5,
  MODIFY opened_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_tickets_opened_by_history FOREIGN KEY (opened_by) REFERENCES users (id) ON DELETE SET NULL,
  DROP FOREIGN KEY tickets_ibfk_6,
  ADD CONSTRAINT fk_tickets_closed_by_history FOREIGN KEY (closed_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE warranty_decisions
  DROP FOREIGN KEY warranty_decisions_ibfk_2,
  MODIFY manager_id BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_warranty_decisions_manager_id_history FOREIGN KEY (manager_id) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE ticket_history
  DROP FOREIGN KEY ticket_history_ibfk_2,
  MODIFY changed_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_ticket_history_changed_by_history FOREIGN KEY (changed_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE complaints
  DROP FOREIGN KEY complaints_ibfk_5,
  MODIFY opened_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_complaints_opened_by_history FOREIGN KEY (opened_by) REFERENCES users (id) ON DELETE SET NULL,
  DROP FOREIGN KEY complaints_ibfk_6,
  ADD CONSTRAINT fk_complaints_closed_by_history FOREIGN KEY (closed_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE nonconformances
  DROP FOREIGN KEY nonconformances_ibfk_3,
  MODIFY created_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_nonconformances_created_by_history FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE attendance
  DROP FOREIGN KEY attendance_ibfk_2,
  MODIFY recorded_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_attendance_recorded_by_history FOREIGN KEY (recorded_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE leave_periods
  DROP FOREIGN KEY leave_periods_ibfk_2,
  MODIFY recorded_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_leave_periods_recorded_by_history FOREIGN KEY (recorded_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE technician_skills
  DROP FOREIGN KEY technician_skills_ibfk_3,
  MODIFY recorded_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_technician_skills_recorded_by_history FOREIGN KEY (recorded_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE work_orders
  DROP FOREIGN KEY work_orders_ibfk_2,
  ADD CONSTRAINT fk_work_orders_closed_by_history FOREIGN KEY (closed_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE visits
  DROP FOREIGN KEY visits_ibfk_2,
  MODIFY technician_id BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_visits_technician_id_history FOREIGN KEY (technician_id) REFERENCES technicians (id) ON DELETE SET NULL,
  DROP FOREIGN KEY visits_ibfk_4,
  MODIFY assigned_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_visits_assigned_by_history FOREIGN KEY (assigned_by) REFERENCES users (id) ON DELETE SET NULL;

ALTER TABLE service_reports
  DROP FOREIGN KEY service_reports_ibfk_2,
  MODIFY submitted_by BIGINT UNSIGNED NULL,
  ADD CONSTRAINT fk_service_reports_submitted_by_history FOREIGN KEY (submitted_by) REFERENCES users (id) ON DELETE SET NULL;
