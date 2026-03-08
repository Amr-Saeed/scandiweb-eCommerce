import { useQuery } from "@apollo/client/react";
import { Link, useLocation } from "react-router-dom";
import { GET_CATEGORIES } from "../../graphql/queries";
import { Category } from "../../types";
import { useCart } from "../../context/CartContext";
import CartOverlay from "../CartOverlay/CartOverlay";
import "./Header.css";

function Header() {
  const location = useLocation();
  const pathSegment = location.pathname.split("/")[1] || "all";
  const activeCategory = pathSegment === "product" ? "" : pathSegment;
  const { data } = useQuery<{ categories: Category[] }>(GET_CATEGORIES);
  const { totalCount, isOverlayOpen, toggleOverlay } = useCart();

  return (
    <>
      <header className="header">
        <nav className="header-nav">
          {data?.categories.map((cat) => {
            const isActive = cat.name === activeCategory;
            return (
              <Link
                key={cat.name}
                to={`/${cat.name}`}
                className={isActive ? "active" : ""}
                data-testid={
                  isActive ? "active-category-link" : "category-link"
                }
              >
                {cat.name}
              </Link>
            );
          })}
        </nav>
        <div className="header-logo">
          <svg
            viewBox="0 0 33 33"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M16.5 0L20.5 8H25.5L21 13.5L23 21L16.5 17L10 21L12 13.5L7.5 8H12.5L16.5 0Z"
              fill="#5ECE7B"
            />
          </svg>
        </div>
        <div className="header-actions">
          <button
            className="cart-btn"
            data-testid="cart-btn"
            onClick={toggleOverlay}
          >
            <svg
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M19.5613 4.87359C19.1822 4.41031 18.5924 4.12873 17.9821 4.12873H5.15889L4.75914 2.63901C4.52718 1.77302 3.72769 1.16895 2.80069 1.16895H0.653099C0.295301 1.16895 0 1.45052 0 1.79347C0 2.13562 0.295301 2.41719 0.653099 2.41719H2.80069C3.11654 2.41719 3.39045 2.61498 3.47434 2.89655L6.18205 12.6876C6.41401 13.5765 7.21349 14.1576 8.14049 14.1576H15.7816C16.6297 14.1576 17.3802 13.6263 17.6694 12.8224L19.8079 7.10979C19.9818 6.6185 19.9403 6.07409 19.5765 5.61082L19.5613 4.87359ZM18.6566 6.57709L16.5765 12.2389C16.4489 12.5765 16.1344 12.8019 15.7816 12.8019H8.14049C7.76155 12.8019 7.42127 12.5501 7.31936 12.1825L5.45168 5.37696H17.9821C18.1965 5.37696 18.3953 5.47234 18.5765 5.69037C18.7423 5.9084 18.7576 6.18997 18.6566 6.57709Z"
                fill="#1D1F22"
              />
              <path
                d="M8.44437 14.9912C7.2443 14.9912 6.25488 15.9398 6.25488 17.0893C6.25488 18.2388 7.2443 19.1875 8.44437 19.1875C9.64445 19.1875 10.6339 18.2388 10.6339 17.0893C10.6339 15.9398 9.64445 14.9912 8.44437 14.9912ZM8.44437 17.9317C7.93255 17.9317 7.51455 17.5266 7.51455 17.0893C7.51455 16.6519 7.93255 16.2469 8.44437 16.2469C8.9562 16.2469 9.3742 16.6519 9.3742 17.0893C9.3742 17.5266 8.9562 17.9317 8.44437 17.9317Z"
                fill="#1D1F22"
              />
              <path
                d="M15.6875 14.9912C14.4875 14.9912 13.498 15.9398 13.498 17.0893C13.498 18.2388 14.4875 19.1875 15.6875 19.1875C16.8876 19.1875 17.877 18.2388 17.877 17.0893C17.877 15.9398 16.8876 14.9912 15.6875 14.9912ZM15.6875 17.9317C15.1757 17.9317 14.7577 17.5266 14.7577 17.0893C14.7577 16.6519 15.1757 16.2469 15.6875 16.2469C16.1993 16.2469 16.6173 16.6519 16.6173 17.0893C16.6173 17.5266 16.1993 17.9317 15.6875 17.9317Z"
                fill="#1D1F22"
              />
            </svg>
            {totalCount > 0 && (
              <span className="cart-count-bubble">{totalCount}</span>
            )}
          </button>
        </div>
      </header>
      {isOverlayOpen && <CartOverlay />}
    </>
  );
}

export default Header;
