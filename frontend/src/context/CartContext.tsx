import React, {
  createContext,
  useContext,
  useReducer,
  useEffect,
  useCallback,
} from "react";
import { CartItem, Product, SelectedAttribute } from "../types";

interface CartState {
  items: CartItem[];
  isOverlayOpen: boolean;
}

type CartAction =
  | {
      type: "ADD_ITEM";
      product: Product;
      selectedAttributes: SelectedAttribute[];
    }
  | { type: "INCREMENT"; index: number }
  | { type: "DECREMENT"; index: number }
  | { type: "CLEAR" }
  | { type: "TOGGLE_OVERLAY" }
  | { type: "SET_OVERLAY"; open: boolean }
  | { type: "LOAD"; items: CartItem[] };

function getCartKey(productId: string, attrs: SelectedAttribute[]): string {
  const sorted = [...attrs].sort((a, b) =>
    a.attributeSetId.localeCompare(b.attributeSetId),
  );
  return `${productId}|${JSON.stringify(sorted)}`;
}

function findItemIndex(
  items: CartItem[],
  productId: string,
  attrs: SelectedAttribute[],
): number {
  const key = getCartKey(productId, attrs);
  return items.findIndex(
    (item) => getCartKey(item.product.id, item.selectedAttributes) === key,
  );
}

function cartReducer(state: CartState, action: CartAction): CartState {
  switch (action.type) {
    case "ADD_ITEM": {
      const existingIndex = findItemIndex(
        state.items,
        action.product.id,
        action.selectedAttributes,
      );
      if (existingIndex >= 0) {
        const newItems = [...state.items];
        newItems[existingIndex] = {
          ...newItems[existingIndex],
          quantity: newItems[existingIndex].quantity + 1,
        };
        return { ...state, items: newItems, isOverlayOpen: true };
      }
      return {
        ...state,
        items: [
          ...state.items,
          {
            product: action.product,
            selectedAttributes: action.selectedAttributes,
            quantity: 1,
          },
        ],
        isOverlayOpen: true,
      };
    }
    case "INCREMENT": {
      const newItems = [...state.items];
      newItems[action.index] = {
        ...newItems[action.index],
        quantity: newItems[action.index].quantity + 1,
      };
      return { ...state, items: newItems };
    }
    case "DECREMENT": {
      const newItems = [...state.items];
      if (newItems[action.index].quantity <= 1) {
        newItems.splice(action.index, 1);
      } else {
        newItems[action.index] = {
          ...newItems[action.index],
          quantity: newItems[action.index].quantity - 1,
        };
      }
      return { ...state, items: newItems };
    }
    case "CLEAR":
      return { ...state, items: [], isOverlayOpen: false };
    case "TOGGLE_OVERLAY":
      return { ...state, isOverlayOpen: !state.isOverlayOpen };
    case "SET_OVERLAY":
      return { ...state, isOverlayOpen: action.open };
    case "LOAD":
      return { ...state, items: action.items };
    default:
      return state;
  }
}

interface CartContextType {
  items: CartItem[];
  isOverlayOpen: boolean;
  addItem: (product: Product, selectedAttributes: SelectedAttribute[]) => void;
  increment: (index: number) => void;
  decrement: (index: number) => void;
  clearCart: () => void;
  toggleOverlay: () => void;
  setOverlay: (open: boolean) => void;
  totalPrice: number;
  totalCount: number;
}

const CartContext = createContext<CartContextType | undefined>(undefined);

export function CartProvider({ children }: { children: React.ReactNode }) {
  const [state, dispatch] = useReducer(cartReducer, {
    items: [],
    isOverlayOpen: false,
  });

  // Load from localStorage on mount
  useEffect(() => {
    try {
      const saved = localStorage.getItem("scandiweb-cart");
      if (saved) {
        const items = JSON.parse(saved) as CartItem[];
        dispatch({ type: "LOAD", items });
      }
    } catch {
      // ignore parse errors
    }
  }, []);

  // Save to localStorage on change
  useEffect(() => {
    localStorage.setItem("scandiweb-cart", JSON.stringify(state.items));
  }, [state.items]);

  const addItem = useCallback(
    (product: Product, selectedAttributes: SelectedAttribute[]) => {
      dispatch({ type: "ADD_ITEM", product, selectedAttributes });
    },
    [],
  );

  const increment = useCallback((index: number) => {
    dispatch({ type: "INCREMENT", index });
  }, []);

  const decrement = useCallback((index: number) => {
    dispatch({ type: "DECREMENT", index });
  }, []);

  const clearCart = useCallback(() => {
    dispatch({ type: "CLEAR" });
  }, []);

  const toggleOverlay = useCallback(() => {
    dispatch({ type: "TOGGLE_OVERLAY" });
  }, []);

  const setOverlay = useCallback((open: boolean) => {
    dispatch({ type: "SET_OVERLAY", open });
  }, []);

  const totalPrice = state.items.reduce((sum, item) => {
    const price = item.product.prices[0]?.amount ?? 0;
    return sum + price * item.quantity;
  }, 0);

  const totalCount = state.items.reduce((sum, item) => sum + item.quantity, 0);

  return (
    <CartContext.Provider
      value={{
        items: state.items,
        isOverlayOpen: state.isOverlayOpen,
        addItem,
        increment,
        decrement,
        clearCart,
        toggleOverlay,
        setOverlay,
        totalPrice,
        totalCount,
      }}
    >
      {children}
    </CartContext.Provider>
  );
}

export function useCart(): CartContextType {
  const context = useContext(CartContext);
  if (!context) {
    throw new Error("useCart must be used within CartProvider");
  }
  return context;
}
