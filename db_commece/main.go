package main

import (
	"fmt"
	"gorm.io/driver/mysql"
	"gorm.io/gorm"
)

/* ======================
   MODELS
====================== */

type Category struct {
	ID   uint   `gorm:"primaryKey"`
	Name string `gorm:"column:nama_kategori"`

	Products []Product `gorm:"foreignKey:CategoryID"`
}

type Product struct {
	ID         uint    `gorm:"primaryKey"`
	CategoryID uint    `gorm:"column:id_kategori"`
	Name       string
	Price      float64
	Image      string
	Status     string
}

type User struct {
	ID             uint   `gorm:"primaryKey"`
	Email          string
	Nama           string
	Alamat         string
	NomorHandphone string
	Password       string
	KeyCheck       string
	Pin            string
	Roles          string
	NewTransaction bool
}

type Transaction struct {
	ID           uint   `gorm:"primaryKey"`
	UserID       uint   `gorm:"column:id_user"`
	NoInvoice    string
	JumlahProduk int
	HargaJual    float64
	Bukti        string
	Waktu        string
	IsStatus     string
	ExpTime      string

	User User `gorm:"foreignKey:UserID"`
}

type TransactionDetail struct {
	ID             uint    `gorm:"primaryKey"`
	RefTransaction uint    `gorm:"column:ref_transaction"`
	ProductID      uint    `gorm:"column:id_produk"`
	Harga          float64
	JumlahBarang   int

	Product Product `gorm:"foreignKey:ProductID"`
}

type Notification struct {
	ID          uint   `gorm:"primaryKey"`
	Description string
	UserID      uint   `gorm:"column:user_id"`
	IsRead      bool
	StatusTrans string
	NoInvoice   string

	User User `gorm:"foreignKey:UserID"`
}

/* ======================
   MAIN
====================== */

func main() {
	dsn := "phpuser:123456@tcp(127.0.0.1:3306)/commerce?charset=utf8mb4&parseTime=True&loc=Local"

	db, err := gorm.Open(mysql.Open(dsn), &gorm.Config{})
	if err != nil {
		panic("failed to connect database")
	}

	fmt.Println("Connected to DB!")

	// Auto migrate tables
	err = db.AutoMigrate(
		&Category{},
		&Product{},
		&User{},
		&Transaction{},
		&TransactionDetail{},
		&Notification{},
	)

	if err != nil {
		panic(err)
	}

	fmt.Println("Database migrated successfully!")
}