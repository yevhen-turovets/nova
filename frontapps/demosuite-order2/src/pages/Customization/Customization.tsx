import { useState, useEffect, useMemo, useRef } from "react";
import { useNavigate, useSearchParams } from "react-router-dom";
import { Form } from "@formio/react";

import { getProductThunk } from "@/store/slices/product/product.thunk";
import { useAppDispatch, useAppSelector } from "@/store/hooks";
import { addItem, updateItem } from "@/store/slices/cart/cart.slice";
import { setSelectedProduct } from "@/store/slices/product/product.slice";
import { SelectedProduct, StepProgress } from "@/components/shared";

import styles from "./Customization.module.css";
import { addExtraProducts } from "@/utils/helpers/addExtraProducts";
import { CUSTOM_STEPS } from "@/common/consts/customization.const";
import { useIsMobile } from "@/hooks";
import { Button } from "@/components/ui";
import { PageLoader } from "@/components/ui/PageLoader/PageLoader";
import savePreviousPage from "@/utils/storageUtils";
import { handleBrandSetup } from "@/utils/brandUtils";
import { Formio } from 'formiojs';

import CustomNumberComponent from '../../components/shared/CustomComponent/CustomNumberComponent';
import CustomRangeComponent from '../../components/shared/CustomComponent/CustomRangeComponent';
import { shallowEqual } from "react-redux";

interface Step {
    number: number;
    title: string;
}

export const Customization: React.FC = () => {
    useEffect(() => {
        Formio.registerComponent('customnumber', CustomNumberComponent);
        Formio.registerComponent('customrange', CustomRangeComponent);
    }, []);
    const dispatch = useAppDispatch();
    const customizationFormInstance = useRef<any>(null);
    const loginFormInstance = useRef<any>(null);
    const navigate = useNavigate();
    const isMobile = useIsMobile(560);

    const [customizationFormData, setCustomizationFormData] = useState<
    TCustomizationData | null
    >(null);
    const [loginFormData, setLoginFormData] = useState<object | null>(null);
    const [activeStep, setActiveStep] = useState<number>(1);
    const [loading, setLoading] = useState<boolean>(true);

    const [productOption, setProductOption] = useState<TProductOption[]>([]);

    const selectedProduct = useAppSelector((state) => state.product.selectedProduct, shallowEqual);
    const { currentBrand, brandApi } = useAppSelector((state) => state.brand, shallowEqual);

    const [searchParams] = useSearchParams();
    const productId = searchParams.get("productId");

    const apiKey = searchParams.get("apiKey") || localStorage.getItem("apiKey") || "";
    const editType = searchParams.get("type") === "edit";

    const items = useAppSelector(
        (state) => state.cart.itemsByApiKey[apiKey] || [],
        shallowEqual
      );

    useEffect(() => {
        if (!editType) {
            //define the base URL for axios requests
            localStorage.setItem("apiKey", apiKey || "");
            //setup currentBrand
            handleBrandSetup(currentBrand, dispatch, brandApi || "");
        }
    }, [apiKey]);

    const [foundItem, setFoundItem] = useState<TProductItem | undefined>(items.find((item) => item.id === Number(productId)));

    const fetchAndUpdateFoundItem = async () => {
        try {
            if (!foundItem) return;
            const product = await dispatch(getProductThunk({ id: Number(productId) })).unwrap();

            const newCustomForm = product.customisation_form || null;
            const newLoginForm = product.login_form || null;

            setFoundItem((prevState): TProductItem | undefined => {
                if (!prevState) return undefined;

                return {
                    ...prevState,
                    customisation_form: newCustomForm,
                    login_form: newLoginForm,
                    customisation_form_id: product.customisation_form_id || null,
                    login_form_id: product.login_form_id || null,
                    customizationFormData: newCustomForm ? prevState.customizationFormData : null,
                    loginFormData: newLoginForm ? prevState.loginFormData : null,
                };
            });
        } catch (error) {
            console.error("Error during fetching product", error);
        }
    };

    useEffect(() => {
        fetchAndUpdateFoundItem();
    }, []);

    const handleCustomizationFormReady = (instance: any) => {
        customizationFormInstance.current = instance;
    };

    const handleLoginFormReady = (instance: any) => {
        loginFormInstance.current = instance;
    };

    const steps: Step[] = useMemo(() => {
        return CUSTOM_STEPS.filter((_, index) => {
            if (index === 0) return !!selectedProduct?.customisation_form?.json;
            if (index === 1) return !!selectedProduct?.login_form?.json;
            return false;
        });
    }, [selectedProduct]);

    const [isCustomizationFormValid, setIsCustomizationFormValid] =
        useState<boolean>(false);
    const [isLoginFormValid, setIsLoginFormValid] = useState<boolean>(false);

    const handleCustomizationFormChange = (schema: { data:  TCustomizationData | null }) => {
        if (!customizationFormInstance.current) {
            // Our form isn't quite ready yet.
            return;
        }
        setCustomizationFormData(schema.data);
        const products = addExtraProducts(schema.data, JSON.parse(selectedProduct?.customisation_form?.json || '{}'));
        setProductOption(products);

        const customizationFormValid =
            customizationFormInstance.current.checkValidity();
        setIsCustomizationFormValid(customizationFormValid);
    };

    const handleLoginFormChange = (schema: { data: object }) => {
        if (!loginFormInstance.current) {
            // Our form isn't quite ready yet.
            return;
        }
        setLoginFormData(schema.data);

        const loginFormValid = loginFormInstance.current.checkValidity();
        setIsLoginFormValid(loginFormValid);
    };

    const handleAddToCart = () => {
        if (!selectedProduct) {
            return;
        }

        if (foundItem) {
            dispatch(
                updateItem({
                    apiKey,
                    item: {
                        ...selectedProduct,
                        loginFormData: loginFormData,
                        customizationFormData: customizationFormData,
                        productOption,
                    },
                })
            );
        } else {
            dispatch(
                addItem({
                    apiKey,
                    item: {
                        ...selectedProduct,
                        total: 1,
                        loginFormData: loginFormData,
                        customizationFormData: customizationFormData,
                        productOption,
                    },
                })
            );
        }

        navigate("/cart");
    };

    useEffect(() => {
        if (!productId) {
            savePreviousPage();
            navigate("/cart", { replace: true });
            return;
        }

        const handleProductData = (
            product: TProductItem,
            productInCart: boolean
        ) => {
            dispatch(setSelectedProduct(product));

            setCustomizationFormData(product.customizationFormData || null);
            setLoginFormData(product.loginFormData || null);

            if (!product.customisation_form && !product.login_form) {
                if (!productInCart) {
                    dispatch(
                        addItem({
                            apiKey,
                            item: {
                                ...product,
                                total: 1,
                                loginFormData: null,
                                customizationFormData: null,
                                productOption: [],
                            },
                        })
                    );
                } else {
                    dispatch(
                        updateItem({apiKey, item: product})
                    )
                }

                savePreviousPage();
                navigate("/cart", { replace: true });
                return;
            }

            savePreviousPage();
            setActiveStep(product.customisation_form ? 1 : 2);
            setLoading(false);
        };

        if (foundItem) {
            handleProductData(foundItem, true);
            setProductOption(foundItem.productOption || []);
        } else {
            dispatch(
                getProductThunk({
                    id: Number(productId),
                    onSuccess: (data: any) => {
                        handleProductData(data, false);
                    },
                })
            );
        }
    }, [productId, foundItem, dispatch, navigate]);

    if (loading) {
        return (
            <PageLoader />
        );
    }
    return (
        <div>
            <StepProgress activeStep={activeStep} steps={steps} />
            <div
                className={
                    isMobile && activeStep === 1 ? styles.containerTest : ""
                }
            >
                <div
                    className={styles.wrapper}
                    style={{ display: activeStep === 1 ? "flex" : "none" }}
                >
                    <div className={styles.customizationWrapper}>
                        <h1>Customization</h1>
                        <Form
                            formReady={handleCustomizationFormReady}
                            submission={{ data: customizationFormData }}
                            form={JSON.parse(
                                selectedProduct?.customisation_form?.json ||
                                    "{}"
                            )}
                            onChange={handleCustomizationFormChange}
                        />
                    </div>
                    <SelectedProduct
                        setActiveStep={setActiveStep}
                        activeStep={activeStep}
                        customizationFormData={customizationFormData}
                        loginFormData={loginFormData}
                        productOption={productOption}
                        isFormValid={isCustomizationFormValid}
                    />
                </div>
                {isMobile && activeStep === 1 && (
                    <>
                        <div className={styles.backButtonWrapper}>
                            {/* <Button
                                onClick={continueShopping}
                                className={styles.backButton}
                            >
                                Back to merchant
                            </Button> */}
                        </div>
                        {!selectedProduct?.login_form?.json ? (
                            <div className={styles.nextButton}>
                                <Button
                                    onClick={handleAddToCart}
                                    disabled={!isCustomizationFormValid}
                                >
                                    {foundItem ? "Save" : "Add to cart"}
                                </Button>
                            </div>
                        ) : (
                            <div className={styles.nextButton}>
                                <Button
                                    onClick={() => setActiveStep(2)}
                                    disabled={!isCustomizationFormValid}
                                >
                                    Next
                                </Button>
                            </div>
                        )}
                    </>
                )}
            </div>

            <div
                className={
                    isMobile && activeStep === 2 ? styles.containerTest : ""
                }
            >
                <div
                    className={styles.wrapper}
                    style={{ display: activeStep === 2 ? "flex" : "none" }}
                >
                    <div
                        className={`${styles.customizationWrapper} ${styles.loginWrapper}`}
                    >
                        <h1>Account Details</h1>
                        <Form
                            formReady={handleLoginFormReady}
                            form={JSON.parse(
                                selectedProduct?.login_form?.json || "{}"
                            )}
                            onChange={handleLoginFormChange}
                            submission={{ data: loginFormData }}
                        />
                    </div>
                    <SelectedProduct
                        setActiveStep={setActiveStep}
                        activeStep={activeStep}
                        customizationFormData={customizationFormData}
                        loginFormData={loginFormData}
                        productOption={productOption}
                        isFormValid={isLoginFormValid}
                    />
                </div>
                {isMobile && activeStep === 2 && (
                    <>
                        {selectedProduct?.customisation_form?.json &&
                            <div className={styles.backButtonWrapper}>
                                <Button
                                    onClick={() => setActiveStep(1)}
                                    className={styles.backButton}
                                    sticky={isMobile}
                                >
                                    Previous
                                </Button>
                            </div>
                        }
                        {/* {!selectedProduct?.customisation_form?.json ? (
                            <div className={styles.backButtonWrapper}>
                                <Button
                                    onClick={continueShopping}
                                    className={styles.backButton}
                                >
                                    Back to merchant
                                </Button>
                            </div>
                        ) : (
                            <div className={styles.backButtonWrapper}>
                                <Button
                                    onClick={() => setActiveStep(1)}
                                    className={styles.backButton}
                                    sticky={isMobile}
                                >
                                    Previous
                                </Button>
                            </div>
                        )} */}
                        <div className={styles.nextButton}>
                            <Button
                                onClick={handleAddToCart}
                                disabled={!isLoginFormValid}
                            >
                                {foundItem ? "Save" : "Add to cart"}
                            </Button>
                        </div>
                    </>
                )}
            </div>
        </div>
    );
};
