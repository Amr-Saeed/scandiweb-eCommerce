import { useMutation } from "@apollo/client/react";
import { PLACE_ORDER } from "../../graphql/mutations";
import { useCart } from "../../context/CartContext";
import { toKebabCase } from "../../utils/toKebabCase";
import "./CartOverlay.css";

function CartOverlay() {
  const {
    items,
    increment,
    decrement,
    clearCart,
    totalPrice,
    totalCount,
    setOverlay,
  } = useCart();
  const [placeOrder] = useMutation(PLACE_ORDER);

  const handlePlaceOrder = async () => {
    if (items.length === 0) return;

    const orderItems = items.map((item) => ({
      productId: item.product.id,
      quantity: item.quantity,
      selectedAttributes: item.selectedAttributes.map((attr) => ({
        attributeSetId: attr.attributeSetId,
        attributeItemId: attr.attributeItemId,
      })),
    }));

    try {
      await placeOrder({ variables: { items: orderItems } });
      clearCart();
    } catch (err) {
      console.error("Order failed:", err);
    }
  };

  const currencySymbol = items[0]?.product.prices[0]?.currency.symbol ?? "$";

  return (
    <>
      <div
        className="cart-overlay-backdrop"
        onClick={() => setOverlay(false)}
      />
      <div className="cart-overlay">
        <div className="cart-overlay-title">
          <strong>My Bag,</strong>{" "}
          <span>
            {totalCount} {totalCount === 1 ? "Item" : "Items"}
          </span>
        </div>

        {items.length === 0 ? (
          <div className="cart-overlay-empty">Your cart is empty</div>
        ) : (
          items.map((item, index) => (
            <div className="cart-overlay-item" key={index}>
              <div className="cart-overlay-item-details">
                <div className="cart-overlay-item-name">
                  {item.product.name}
                </div>
                <div className="cart-overlay-item-price">
                  {item.product.prices[0]?.currency.symbol}
                  {item.product.prices[0]?.amount.toFixed(2)}
                </div>

                {item.product.attributes.map((attrSet) => {
                  const kebabName = toKebabCase(attrSet.name);
                  const selectedAttr = item.selectedAttributes.find(
                    (sa) => sa.attributeSetId === attrSet.id,
                  );
                  return (
                    <div
                      key={attrSet.id}
                      className="cart-overlay-attr-group"
                      data-testid={`cart-item-attribute-${kebabName}`}
                    >
                      <div className="cart-overlay-attr-label">
                        {attrSet.name}:
                      </div>
                      <div className="cart-overlay-attr-options">
                        {attrSet.items.map((attrItem) => {
                          const isSelected =
                            selectedAttr?.attributeItemId === attrItem.id;
                          const kebabItemValue = toKebabCase(attrItem.value);
                          if (attrSet.type === "swatch") {
                            return (
                              <div
                                key={attrItem.id}
                                className={`cart-overlay-attr-option swatch${isSelected ? " selected" : ""}`}
                                style={{ backgroundColor: attrItem.value }}
                                data-testid={`cart-item-attribute-${kebabName}-${kebabItemValue}${isSelected ? "-selected" : ""}`}
                              />
                            );
                          }
                          return (
                            <div
                              key={attrItem.id}
                              className={`cart-overlay-attr-option${isSelected ? " selected" : ""}`}
                              data-testid={`cart-item-attribute-${kebabName}-${kebabItemValue}${isSelected ? "-selected" : ""}`}
                            >
                              {attrItem.value}
                            </div>
                          );
                        })}
                      </div>
                    </div>
                  );
                })}
              </div>

              <div className="cart-overlay-quantity">
                <button
                  data-testid="cart-item-amount-increase"
                  onClick={() => increment(index)}
                >
                  +
                </button>
                <span
                  className="cart-overlay-quantity-value"
                  data-testid="cart-item-amount"
                >
                  {item.quantity}
                </span>
                <button
                  data-testid="cart-item-amount-decrease"
                  onClick={() => decrement(index)}
                >
                  -
                </button>
              </div>

              <img
                className="cart-overlay-item-image"
                src={item.product.gallery[0]}
                alt={item.product.name}
              />
            </div>
          ))
        )}

        <div className="cart-overlay-total">
          <span className="cart-overlay-total-label">Total</span>
          <span className="cart-overlay-total-value" data-testid="cart-total">
            {currencySymbol}
            {totalPrice.toFixed(2)}
          </span>
        </div>

        <button
          className="cart-overlay-place-order"
          onClick={handlePlaceOrder}
          disabled={items.length === 0}
        >
          Place Order
        </button>
      </div>
    </>
  );
}

export default CartOverlay;
