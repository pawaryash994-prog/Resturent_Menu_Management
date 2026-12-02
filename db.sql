
USE PHP_TEST;
create table users(id int AUTO_INCREMENT PRIMARY KEY, name varchar(100) ,email varchar(100)unique , password varchar(225) not null,mobile varchar(15), date_of_brith DATE ,food_preference ENUM('vegetarian','non-vegetarian'),city ENUM('Mumbai','Pune','Nashik'),address varchar(100));

create table menu(id int AUTO_INCREMENT PRIMARY KEY,dish_name varchar(100),category varchar(100),food_type varchar(100),price decimal(10,2), available_date DATE , description varchar(100));

