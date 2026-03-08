import { gql } from "@apollo/client/core";

export const PLACE_ORDER = gql`
  mutation PlaceOrder($items: [OrderItemInput!]!) {
    placeOrder(items: $items) {
      id
      total
    }
  }
`;
