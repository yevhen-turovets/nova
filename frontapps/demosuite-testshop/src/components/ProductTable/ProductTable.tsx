import React, { useContext, useEffect } from "react";
import { Table, Button } from "antd";

import styles from "./ProductTable.module.css";
import EnvContext from "../../context/EnvContext";

interface ProductTableProps {
    products: TProduct[];
    total: number;
    currentPage: number;
    pageSize: number;
    onPageChange: (page: number) => void;
}

export const ProductTable: React.FC<ProductTableProps> = ({
    products,
    total,
    currentPage,
    pageSize,
    onPageChange,
}) => {
    const { apiKey, checkoutUrl } = useContext(EnvContext);

    useEffect(() => {
        if (!window.modalComponent) {
            window.modalComponent = window.loadModal("modal-root");
        }
    });

    const onAddToCart = (id: number) => {
        // const checkoutBaseUrl = import.meta.env.VITE_CHECKOUT_BASE_URL;

        const url = `${checkoutUrl}/customization?apiKey=${apiKey}&productId=${id}`;
        // window.location.href = url;
        const windowName = "cartWindow";
        window.open(url, windowName);
    };

    const appendModalCheckoutHashToCurrentUrl = (id: number) => {
        if (window.modalComponent) {
            window.modalComponent.openModal(id, apiKey);
        }
    };

    const totalPages = Math.ceil(total / pageSize);

    const columns = [
        {
            title: "Product Name",
            dataIndex: "name",
            key: "name",
            render: (_: unknown, record: TProduct) => (
                <div
                    style={{
                        display: "flex",
                        flexDirection: "column",
                    }}
                >
                    <span>{record.name}</span>
                    {record.stock_status === "out_of_stock" && (
                        <span
                            style={{
                                fontWeight: 600,
                            }}
                        >
                            Out of stock
                        </span>
                    )}
                </div>
            ),
        },
        {
            title: "Short description",
            dataIndex: "short_description",
            key: "short_description",
        },
        {
            title: "Price",
            dataIndex: "price",
            key: "price",
        },
        {
            title: "Category",
            key: "categoryName",
            render: (_: unknown, record: TProduct) => (
                <span>{record?.categories?.[0]?.name || "-"}</span>
            ),
        },
        {
            title: "",
            key: "action",
            render: (_: unknown, record: TProduct) => (
                <div className={styles.buttonContainer}>
                    <Button
                        type="primary"
                        onClick={() => onAddToCart(record.id)}
                        disabled={record.stock_status === "out_of_stock"}
                    >
                        Add to Cart
                    </Button>
                    <Button
                        type="primary"
                        onClick={() =>
                            appendModalCheckoutHashToCurrentUrl(record.id)
                        }
                        disabled={record.stock_status === "out_of_stock"}
                    >
                        Add Modal
                    </Button>
                </div>
            ),
        },
    ];

    return (
        <Table<TProduct>
            columns={columns}
            dataSource={products}
            rowKey="id"
            pagination={
                totalPages > 1
                    ? {
                          current: currentPage,
                          total: total,
                          pageSize: pageSize,
                          onChange: onPageChange,
                          showSizeChanger: false,
                      }
                    : false
            }
        />
    );
};
