import { useParams } from "react-router-dom";
import { useQuery } from "@apollo/client/react";
import { useState } from "react";
import { GET_PRODUCT } from "../../graphql/queries";
import { Product, SelectedAttribute } from "../../types";
import { useCart } from "../../context/CartContext";
import { toKebabCase } from "../../utils/toKebabCase";
import { parseHtml } from "../../utils/parseHtml";
import ProductGallery from "../../components/ProductGallery/ProductGallery";
import "./ProductPage.css";

function ProductPage() {
  const { id } = useParams<{ id: string }>();
  const { addItem } = useCart();
  const [selectedAttrs, setSelectedAttrs] = useState<Record<string, string>>(
    {},
  );

  const { data, loading, error } = useQuery<{ product: Product }>(GET_PRODUCT, {
    variables: { id },
  });

  if (loading) {
    return <div className="product-page-loading">Loading...</div>;
  }

  if (error || !data?.product) {
    return <div className="product-page-error">Product not found</div>;
  }

  const product = data.product;

  const allAttributesSelected =
    product.attributes.length === 0 ||
    product.attributes.every(
      (attrSet) => selectedAttrs[attrSet.id] !== undefined,
    );

  const canAddToCart = product.inStock && allAttributesSelected;

  const handleAddToCart = () => {
    if (!canAddToCart) return;
    const attrs: SelectedAttribute[] = Object.entries(selectedAttrs).map(
      ([setId, itemId]) => ({
        attributeSetId: setId,
        attributeItemId: itemId,
      }),
    );
    addItem(product, attrs);
  };

  const handleSelectAttribute = (setId: string, itemId: string) => {
    setSelectedAttrs((prev) => ({ ...prev, [setId]: itemId }));
  };

  const price = product.prices[0];

  return (
    <div className="product-page">
      <ProductGallery images={product.gallery} />

      <div className="product-page-info">
        <div className="product-page-brand">{product.brand}</div>
        <div className="product-page-name">{product.name}</div>

        {product.attributes.map((attrSet) => {
          const kebabName = toKebabCase(attrSet.name);
          return (
            <div
              key={attrSet.id}
              className="product-page-attr-group"
              data-testid={`product-attribute-${kebabName}`}
            >
              <div className="product-page-attr-label">{attrSet.name}:</div>
              <div className="product-page-attr-options">
                {attrSet.items.map((item) => {
                  const isSelected = selectedAttrs[attrSet.id] === item.id;
                  if (attrSet.type === "swatch") {
                    return (
                      <button
                        key={item.id}
                        className={`product-page-attr-option swatch${isSelected ? " selected" : ""}`}
                        style={{ backgroundColor: item.value }}
                        onClick={() =>
                          handleSelectAttribute(attrSet.id, item.id)
                        }
                        title={item.displayValue}
                      />
                    );
                  }
                  return (
                    <button
                      key={item.id}
                      className={`product-page-attr-option${isSelected ? " selected" : ""}`}
                      onClick={() => handleSelectAttribute(attrSet.id, item.id)}
                    >
                      {item.value}
                    </button>
                  );
                })}
              </div>
            </div>
          );
        })}

        <div className="product-page-price-section">
          <div className="product-page-price-label">Price:</div>
          <div className="product-page-price-value">
            {price?.currency.symbol}
            {price?.amount.toFixed(2)}
          </div>
        </div>

        <button
          className="product-page-add-to-cart"
          data-testid="add-to-cart"
          onClick={handleAddToCart}
          disabled={!canAddToCart}
        >
          Add to Cart
        </button>

        <div
          className="product-page-description"
          data-testid="product-description"
        >
          {parseHtml(product.description)}
        </div>
      </div>
    </div>
  );
}

export default ProductPage;
