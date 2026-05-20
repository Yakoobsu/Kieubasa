#include <iostream>
#include <fstream>
#include <vector>
using namespace std;
void pliki(string name)
{
    int row;
    vector <int> vec,even,odd;
    fstream plik,wynik;
    plik.open(name, ios::in);
    switch (plik.good())
    {
        case true:
            cout<<"Liczby:"<<endl;
            while(plik>>row)
            {
                cout<<row<<" ";
                vec.push_back(row);
                switch(row%2==0)
                {
                    case true:
                        even.push_back(row);
                        break;
                    case false:
                        odd.push_back(row);
                        break;
                }
            }
            cout<<endl<<"Ilość liczb: "<<vec.size();
            wynik.open("wynik.txt", ios::out);
            wynik<<"Wszystkie Liczby"<<endl;
            for(int i=0;i<vec.size();i++)
            {
                wynik<<vec[i]<<" ";
            }
            wynik<<endl<<"Parzyste:"<<endl;
            for(int i=0;i<even.size();i++)
            {
                wynik<<even[i]<<" ";
            }
            wynik<<endl<<"Nieparzyste:"<<endl;
            for(int i=0;i<odd.size();i++)
            {
                wynik<<odd[i]<<" ";
            }
            plik.close();
            wynik.close();
            break;
        case false:
            cout<<"Nie można otworzyć pliku"<<endl;
    }
}
void menu()
{
    int opt;
    cout<<"Wybierz plik: "<<endl<<"[1] dane1.txt"<<endl<<"[2] dane2.txt"<<endl<<"[user]: ";
    cin>>opt;
    switch (opt)
    {
        case 1:
            system("cls");
            pliki("dane1.txt");
            break;
        case 2:
            system("cls");
            pliki("dane2.txt");
            break;
        default:
            cout<<"Nie ma takiego pliku spróbuj jeszcze raz";
            system("pause>null");
            system("cls");
            menu();
    }
}
int main()
{
    setlocale(LC_ALL,"pl-PL.utf8");
    menu();
    
    system("pause > null");
    return 0;
}