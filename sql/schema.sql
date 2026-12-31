create database if not exists db_sungrid;
use db_sungrid;

-- 1. Customers Table
create table tbl_customers(
    id int auto_increment primary key,
    full_name varchar(100) not null,
    email varchar(150) not null unique,
    password_hash varchar(255) not null,
    phone varchar(20) not null,
    address varchar(255) not null,
    created_at datetime default current_timestamp
) engine=innodb;
-- ***************************************************************

-- 2. Staff Table
create table tbl_staff(
    id int auto_increment primary key,
    username varchar(50) not null unique,
    password_hash varchar(255) not null,
    created_at datetime default current_timestamp
) engine=innodb;
-- ***************************************************************

-- 3. Service Requests Table
create table tbl_requests(
    id int auto_increment primary key,
    customer_id int not null,
    foreign key (customer_id) references tbl_customers(id),
    category enum('Panel fault', 'Inverter issue', 'Cleaning', 'Billing') not null,
    description text not null,
    address varchar(255) not null,
    photo_file varchar(255) null,
    status enum('Open', 'In Progress', 'Resolved', 'Closed') not null default 'Open',
    created_at datetime default current_timestamp,
    updated_at datetime default current_timestamp on update current_timestamp
) engine=innodb;
-- ***************************************************************

-- 4. Service Request Status History Table
create table tbl_status_history(
    id int auto_increment primary key,
    request_id int not null,
    foreign key (request_id) references tbl_requests(id),
    status enum('Open', 'In Progress', 'Resolved', 'Closed') not null,
    note text null,
    changed_by int null,
    foreign key (changed_by) references tbl_staff(id),
    created_at datetime default current_timestamp
) engine=innodb;