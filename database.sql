USE farming_management;

CREATE TABLE farmers (
    farmer_id INT NOT NULL AUTO_INCREMENT,
    farmer_name VARCHAR(100),
    phone VARCHAR(15),
    address VARCHAR(255),
    PRIMARY KEY (farmer_id)
);

CREATE TABLE crops (
    crop_id INT NOT NULL AUTO_INCREMENT,
    crop_name VARCHAR(100),
    season VARCHAR(50),
    quantity INT,
    PRIMARY KEY (crop_id)
);