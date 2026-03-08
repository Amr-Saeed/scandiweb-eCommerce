import { useNavigate } from "react-router-dom";
import { Product, SelectedAttribute } from "../../types";
import { useCart } from "../../context/CartContext";
import { toKebabCase } from "../../utils/toKebabCase";
import "./ProductCard.css";

interface ProductCardProps {
  product: Product;
}

function ProductCard({ product }: ProductCardProps) {
  const navigate = useNavigate();
  const { addItem } = useCart();

  const handleClick = () => {
    navigate(`/product/${product.id}`);
  };

  const handleQuickShop = (e: React.MouseEvent) => {
    e.stopPropagation();
    // Add with default (first) attribute options
    const defaultAttrs: SelectedAttribute[] = product.attributes.map(
      (attrSet) => ({
        attributeSetId: attrSet.id,
        attributeItemId: attrSet.items[0]?.id ?? "",
      }),
    );
    addItem(product, defaultAttrs);
  };

  const price = product.prices[0];

  return (
    <div
      className={`product-card${!product.inStock ? " out-of-stock" : ""}`}
      data-testid={`product-${toKebabCase(product.name)}`}
      onClick={handleClick}
    >
      <div
        className={`product-card-image-wrapper${!product.inStock ? " out-of-stock" : ""}`}
      >
        <img
          className="product-card-image"
          src={product.gallery[0]}
          alt={product.name}
        />
        {!product.inStock && (
          <div className="product-card-out-of-stock">Out of stock</div>
        )}
        {product.inStock && (
          <button className="product-card-quick-shop" onClick={handleQuickShop}>
            <svg
              viewBox="0 0 24 24"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M19.5613 4.87359C19.1822 4.41031 18.5924 4.12873 17.9821 4.12873H5.15889L4.75914 2.63901C4.52718 1.77302 3.72769 1.16895 2.80069 1.16895H0.653099C0.295301 1.16895 0 1.45052 0 1.79347C0 2.13562 0.295301 2.41719 0.653099 2.41719H2.80069C3.11654 2.41719 3.39045 2.61498 3.47434 2.89655L6.18205 12.6876C6.41401 13.5765 7.21349 14.1576 8.14049 14.1576H15.7816C16.6297 14.1576 17.3802 13.6263 17.6694 12.8224L19.8079 7.10979C19.9818 6.6185 19.9403 6.07409 19.5765 5.61082L19.5613 4.87359Z"
                fill="white"
              />
              <circle cx="8.44437" cy="17.0893" r="2.09821" fill="white" />
              <circle cx="15.6875" cy="17.0893" r="2.09821" fill="white" />
            </svg>
          </button>
        )}
      </div>
      <div className="product-card-name">{product.name}</div>
      <div className="product-card-price">
        {price?.currency.symbol}
        {price?.amount.toFixed(2)}
      </div>
    </div>
  );
}

export default ProductCard;
