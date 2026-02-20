import React, { useEffect, useState, useRef, useContext } from "react";
import { Layout, Spin, Menu } from "antd";
import axios from "axios";
import {
  TOTAL_PAGE_SIZE_FOR_PRODUCTS,
  TOTAL_PAGE_SIZE_FOR_CATEGORIES,
} from "./consts";
import { ProductTable } from "./components";
import styles from "./App.module.css";
import EnvironmentSettings from "./components/EnvSettings/EnvSettings";
import EnvContext from "./context/EnvContext";
import { fetchCategories, fetchProducts } from "./api/api";

const { Content, Sider } = Layout;

const App: React.FC = () => {
  const [products, setProducts] = useState<TProduct[]>([]);
  const [categories, setCategories] = useState<TCategory[]>([]);
  const [loading, setLoading] = useState<boolean>(false);
  const [selectedCategory, setSelectedCategory] = useState<number>(0);
  const [totalProducts, setTotalProducts] = useState<number>(0);
  const [currentPage, setCurrentPage] = useState<number>(1);

  const [hasMoreCategories, setHasMoreCategories] = useState<boolean>(true);
  const [currentCategoryPage, setCurrentCategoryPage] = useState<number>(1);

  const { selectEnv, apiKey, apiEndpoint } = useContext(EnvContext);

  //define the base URL for axios requests
  axios.defaults.baseURL = apiEndpoint;

  const sidebarRef = useRef<HTMLDivElement>(null);
  const isFirstRender = useRef(true);

  const handleTableChange = (page: number) => {
    setCurrentPage(page);
  };

  const handleCategoryScroll = () => {
    const sidebar = sidebarRef.current;
    if (sidebar) {
      const { scrollTop, scrollHeight, clientHeight } = sidebar;
      if (scrollTop + clientHeight >= scrollHeight - 10 && hasMoreCategories) {
        setCurrentCategoryPage((prevPage) => prevPage + 1);
      }
    }
  };

  useEffect(() => {
    setHasMoreCategories(true);
    setCategories([]);
    setProducts([]);

    fetchCategories(1, apiKey, TOTAL_PAGE_SIZE_FOR_CATEGORIES)
    .then((data) => {
      setCategories(data.data || []);
    })
    .catch((error) => {
      console.error("Error fetching initial categories:", error);
    });
  }, [apiKey, apiEndpoint, selectEnv]);

  useEffect(() => {
    if (isFirstRender.current) {
      isFirstRender.current = false;
      return;
    }

    if (!hasMoreCategories) return;

    fetchCategories(currentCategoryPage, apiKey, TOTAL_PAGE_SIZE_FOR_CATEGORIES)
      .then((data) => {
        setCategories((prev) => [...prev, ...data.data]);
        if (currentCategoryPage >= data.last_page) {
          setHasMoreCategories(false);
        }
      })
      .catch((error) => {
        console.error("Error fetching more categories:", error);
      });

  }, [currentCategoryPage]);

  useEffect(() => {
    setLoading(true);

    fetchProducts(currentPage, selectedCategory, apiKey, TOTAL_PAGE_SIZE_FOR_PRODUCTS)
    .then((data) => {
      setProducts(data.data || []);
      setTotalProducts(data.total);
    })
    .catch((error) => {
      console.error("Error fetching products:", error);
    })
    .finally(() => {
      setLoading(false);
    });
  }, [currentPage, selectedCategory, apiKey, apiEndpoint, selectEnv]);

  return (
    <Layout className={styles.layout}>
      <Sider
        width={320}
        className={styles.sidebar}
        ref={sidebarRef}
        onScroll={handleCategoryScroll}
      >
        <EnvironmentSettings />
        <Menu mode="inline" selectedKeys={[selectedCategory.toString()]}>
          <Menu.Item
            key="0"
            onClick={() => {
              setSelectedCategory(0);
              setCurrentPage(1);
            }}
            className={!selectedCategory ? styles.activeCategory : ""}
          >
            All categories
          </Menu.Item>

          {categories.map((category) => (
            <Menu.Item
              key={category.id.toString()}
              onClick={() => {
                setSelectedCategory(category.id);
                setCurrentPage(1);
              }}
              className={
                category.id === selectedCategory ? styles.activeCategory : ""
              }
            >
              {category.name}
            </Menu.Item>
          ))}
        </Menu>
      </Sider>
      <Content className={styles.content}>
        {loading ? (
          <Spin size="large" className={styles.styledSpin} />
        ) : (
          <ProductTable
            products={products}
            total={totalProducts}
            currentPage={currentPage}
            pageSize={TOTAL_PAGE_SIZE_FOR_PRODUCTS}
            onPageChange={handleTableChange}
          />
        )}
      </Content>
    </Layout>
  );
};

export default App;
