# Fungsi untuk melakukan bubble sort
def bubble_sort(data):
    n = len(data)

    # Loop sebanyak n-1
    for i in range(n):
        # Loop dari 0 sampai n-i-1
        for j in range(0, n - i - 1):
            # Tukar elemen jika lebih besar
            if data[j] > data[j + 1]:
                data[j], data[j + 1] = data[j + 1], data[j]
    return data


# Input data dari pengguna
data_input = input("Masukkan angka dipisahkan dengan koma (contoh: 4,2,1,3): ")
data_list = [int(x) for x in data_input.split(",")]

# Cetak data sebelum sorting
print("Data sebelum diurutkan:", data_list)

# Sorting dengan bubble sort
hasil_sort = bubble_sort(data_list)

# Cetak hasil sorting
print("Data setelah diurutkan:", hasil_sort)




# Fungsi untuk melakukan binary search 
def binary_search (data, target): 
    left = 0
    right = len(data) - 1

    while left <= right: 
        mid = (left + right )//2 
        if data [mid] == target:
            return mid # Mengembalikan indeks jika ditemukan
        elif data [mid] < target:
            left = mid + 1 
        else : 
            right = mid + 1 

    
    return -1 # Tidak Ditemukan 