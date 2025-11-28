import HtmlWebpackPlugin from "html-webpack-plugin";
import path from "path";

export default {
  entry: "./src/js/main.js",
  output: {
    filename: "bundle.js",
    path: path.resolve("./dist"),
    clean: true,
  },
  module: {
    rules: [
      {
        test: /\.scss$/,
        use: ["style-loader", "css-loader", "sass-loader"],
      },
    ],
  },
  plugins: [new HtmlWebpackPlugin({ template: "./src/views/index.php" })],
  devServer: {
    static: "./dist",
    open: true,
    hot: true,
  },
};
