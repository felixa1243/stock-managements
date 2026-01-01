<div>
    Product List
    <table>
        <thead>
            <tr>
                <td>
                    Product Name
                </td>
                <td>
                    Product Price
                </td>
                <td>
                    Product Description
                </td>
            </tr>
        </thead>
        <tbody>
            @foreach ($this->products as $product)
                <tr>
                    <td>
                        {{ $product->name }}
                    </td>
                    <td>
                        {{ $product->price }}
                    </td>
                    <td>
                        {{ $product->description }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
